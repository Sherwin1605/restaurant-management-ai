<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Env;
use App\Core\Logger;
use SePay\Builders\CheckoutBuilder;
use SePay\SePayClient;

/**
 * SePay Payment Gateway adapter: checkout form + IPN webhook.
 *
 * Credentials are read from the environment only. This class never logs secrets.
 */
final class SepayService
{
    public static function configured(): bool
    {
        return (bool) (Env::get('SEPAY_MERCHANT_ID') && Env::get('SEPAY_SECRET_KEY'));
    }

    public static function client(): SePayClient
    {
        if (!self::configured()) {
            throw new \RuntimeException('SePay merchant ID/secret key is not configured.');
        }
        $environment = (Env::get('SEPAY_MODE', 'sandbox') ?? 'sandbox') === 'production'
            ? SePayClient::ENVIRONMENT_PRODUCTION
            : SePayClient::ENVIRONMENT_SANDBOX;

        return new SePayClient(
            (string) Env::get('SEPAY_MERCHANT_ID'),
            (string) Env::get('SEPAY_SECRET_KEY'),
            $environment,
        );
    }

    /**
     * Build the SePay checkout form fields and endpoint.
     */
    public static function checkoutFields(int $invoiceId, string $successUrl, string $errorUrl, string $cancelUrl): array
    {
        $invoice = Database::fetchOne('SELECT * FROM invoices WHERE id = %s', [$invoiceId]);
        if ($invoice === null) {
            throw new \RuntimeException('Invoice not found.');
        }
        if ((float) $invoice['total'] <= 0) {
            throw new \RuntimeException('Invoice total must be greater than zero.');
        }

        $data = CheckoutBuilder::make()
            ->currency('VND')
            ->orderAmount((int) round((float) $invoice['total']))
            ->operation('PURCHASE')
            ->orderDescription('Thanh toan hoá đơn ' . $invoice['invoice_code'])
            ->orderInvoiceNumber($invoice['invoice_code'])
            ->successUrl($successUrl)
            ->errorUrl($errorUrl)
            ->cancelUrl($cancelUrl)
            ->build();

        $checkout = self::client()->checkout();
        $fields = $checkout->generateFormFields($data);
        $action = $checkout->getCheckoutUrl(Env::get('SEPAY_MODE', 'sandbox') ?? 'sandbox');

        return [
            'fields' => $fields,
            'action' => $action,
            'method' => 'POST',
            'environment' => Env::get('SEPAY_MODE', 'sandbox') ?? 'sandbox',
        ];
    }

    public static function verifyCheckoutSignature(array $fields, string $signature): bool
    {
        try {
            return self::client()->checkout()->verifySignature($fields, $signature);
        } catch (\Throwable $e) {
            Logger::error('SePay checkout signature verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify and process a SePay IPN webhook. The IPN is idempotent by event id.
     */
    public static function handleIpn(array $payload, ?string $rawBody = null, ?string $signature = null): array
    {
        $secret = (string) (Env::get('SEPAY_WEBHOOK_SECRET') ?? '');
        if ($secret === '' || $signature === null || $signature === '') {
            Logger::warning('Sepay IPN rejected: missing signature/secret', ['keys' => array_keys($payload)]);
            return ['success' => false, 'error' => 'Missing webhook signature or SEPAY_WEBHOOK_SECRET.'];
        }

        $raw = $rawBody ?? json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $expected = hash_hmac('sha256', (string) $raw, $secret);
        if (!hash_equals($expected, (string) $signature)) {
            Logger::warning('Sepay IPN rejected: invalid signature');
            return ['success' => false, 'error' => 'Invalid signature.'];
        }

        $eventId = (string) ($payload['id'] ?? $payload['event_id'] ?? $payload['transaction_id'] ?? '');
        if ($eventId === '') {
            $eventId = hash('sha256', (string) $raw);
        }
        $existing = Database::fetchOne('SELECT id FROM sepay_webhook_logs WHERE event_id = %s', [$eventId]);
        if ($existing !== null) {
            return ['success' => true, 'duplicate' => true, 'event_id' => $eventId];
        }

        $reference = (string) ($payload['reference'] ?? $payload['code'] ?? $payload['order_invoice_number'] ?? '');
        $amount = (float) ($payload['transfer_amount'] ?? $payload['amount'] ?? 0);
        $transactionId = (string) ($payload['transaction_id'] ?? $payload['id'] ?? '');
        $status = (string) ($payload['status'] ?? $payload['transaction_status'] ?? '');

        Database::execute(
            'INSERT INTO sepay_webhook_logs (event_id, transaction_id, code, amount, content, status, raw, processed_at)
             VALUES (%s, %s, %s, %s, %s, %s, %s, NULL)',
            [$eventId, $transactionId, $reference, $amount, substr((string) ($payload['transfer_message'] ?? ''), 0, 1000), $status, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)],
        );

        $payment = self::findPaymentForReference($reference);
        if ($payment === null) {
            Logger::warning('Sepay IPN for unknown payment', ['reference' => $reference, 'event_id' => $eventId]);
            Database::execute('UPDATE sepay_webhook_logs SET processed_at = NOW() WHERE event_id = %s', [$eventId]);
            return ['success' => true, 'matched' => false, 'event_id' => $eventId];
        }

        $invoiceId = $payment['invoice_id'] !== null ? (int) $payment['invoice_id'] : null;
        $reservationId = $payment['reservation_id'] !== null ? (int) $payment['reservation_id'] : null;
        $isPaidAmount = $amount + 0.001 >= (float) $payment['amount'];

        if (!$isPaidAmount) {
            Database::execute('UPDATE sepay_webhook_logs SET processed_at = NOW() WHERE event_id = %s', [$eventId]);
            return ['success' => true, 'matched' => true, 'amount_ok' => false, 'event_id' => $eventId];
        }

        Database::transaction(static function () use ($payment, $invoiceId, $reservationId, $amount, $eventId, $payload, $status): void {
            Database::execute(
                'UPDATE payments SET status = %s, paid_at = COALESCE(paid_at, NOW()), webhook_payload = %s WHERE id = %s',
                ['paid', json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $payment['id']],
            );

            if ($invoiceId !== null) {
                Database::execute(
                    'UPDATE invoices SET status = %s, payment_method = %s WHERE id = %s',
                    ['paid', 'sepay', $invoiceId],
                );

                $orderId = isset($payment['order_id']) && $payment['order_id'] !== null ? (int) $payment['order_id'] : null;
                if ($orderId !== null) {
                    $order = Database::fetchOne('SELECT status FROM orders WHERE id = %s', [$orderId]);
                    if ($order !== null && $order['status'] !== 'cancelled') {
                        Database::execute('UPDATE orders SET status = %s WHERE id = %s', ['completed', $orderId]);
                    }
                }
            }

            if ($reservationId !== null) {
                $reservation = Database::fetchOne('SELECT deposit_amount, deposit_paid, status FROM reservations WHERE id = %s', [$reservationId]);
                if ($reservation !== null) {
                    $newPaid = min((float) $reservation['deposit_amount'], (float) $reservation['deposit_paid'] + $amount);
                    Database::execute('UPDATE reservations SET deposit_paid = %s WHERE id = %s', [$newPaid, $reservationId]);
                    if (in_array($reservation['status'], ['pending', 'confirmed'], true)) {
                        Database::execute('UPDATE reservations SET status = %s WHERE id = %s', ['confirmed', $reservationId]);
                    }
                }
            }

            Database::execute('UPDATE sepay_webhook_logs SET processed_at = NOW() WHERE event_id = %s', [$eventId]);
        });

        AuditService::log('payment.sepay_ipn', 'payments', (int) $payment['id'], null, ['event_id' => $eventId, 'amount' => $amount]);

        return ['success' => true, 'matched' => true, 'payment_id' => (int) $payment['id'], 'event_id' => $eventId];
    }

    private static function findPaymentForReference(string $reference): ?array
    {
        $reference = trim($reference);
        if ($reference === '') {
            return null;
        }

        $payment = Database::fetchOne(
            'SELECT p.*, i.invoice_code, i.order_id, i.reservation_id, i.total AS invoice_total
             FROM payments p
             LEFT JOIN invoices i ON i.id = p.invoice_id
             WHERE p.provider_reference = %s
             LIMIT 1',
            [$reference],
        );
        if ($payment !== null) {
            return $payment;
        }

        $payment = Database::fetchOne(
            'SELECT p.*, i.invoice_code, i.order_id, i.reservation_id, i.total AS invoice_total
             FROM payments p
             JOIN invoices i ON i.id = p.invoice_id
             WHERE i.invoice_code = %s AND p.status = %s
             LIMIT 1',
            [$reference, 'pending'],
        );
        if ($payment !== null) {
            return $payment;
        }

        return Database::fetchOne(
            'SELECT p.*, i.invoice_code, i.order_id, i.reservation_id, i.total AS invoice_total
             FROM payments p
             JOIN invoices i ON i.id = p.invoice_id
             WHERE i.reservation_id IN (SELECT id FROM reservations WHERE code = %s) AND p.status = %s
             LIMIT 1',
            [$reference, 'pending'],
        );
    }

    /**
     * Build a VietQR image URL for a bank-transfer payment/deposit.
     */
    public static function qrUrl(string $accountNumber, string $bankName, float $amount, string $description): string
    {
        $account = rawurlencode($accountNumber);
        $bank = rawurlencode($bankName);
        $memo = rawurlencode($description);
        return 'https://vietqr.app/img?acc=' . $account . '&bank=' . $bank . '&amount=' . number_format($amount, 0, '.', '') . '&des=' . $memo;
    }
}
