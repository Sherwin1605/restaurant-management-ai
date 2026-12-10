<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Env;
use App\Core\Logger;

/**
 * Thin server-side client for the FastAPI AI service.
 * The browser never sees the Gemini key; it calls the PHP REST API.
 */
final class AiService
{
    private static ?string $baseUrl = null;

    public static function baseUrl(): string
    {
        self::$baseUrl ??= rtrim(Env::get('AI_BASE_URL', 'http://127.0.0.1:8001') ?? 'http://127.0.0.1:8001', '/');
        return self::$baseUrl;
    }

    public static function recommend(array $input): array
    {
        $message = trim((string) ($input['message'] ?? ''));
        if ($message === '') {
            return ['success' => false, 'error' => 'Vui lòng nhập câu hỏi.'];
        }

        $userId = Auth::id() ?? 0;
        $conversationId = isset($input['conversation_id']) && (int) $input['conversation_id'] > 0
            ? (int) $input['conversation_id']
            : null;

        if ($conversationId === null) {
            $title = mb_substr($message, 0, 120);
            Database::execute(
                'INSERT INTO ai_conversations (user_id, title) VALUES (%s, %s)',
                [$userId, $title],
            );
            $conversationId = (int) Database::lastId();
        } else {
            $owner = Database::fetchOne('SELECT user_id FROM ai_conversations WHERE id = %s', [$conversationId]);
            if ($owner === null || (int) $owner['user_id'] !== $userId) {
                return ['success' => false, 'error' => 'Không tìm thấy cuộc hội thoại.'];
            }
        }

        Database::execute(
            'INSERT INTO ai_messages (conversation_id, role, content) VALUES (%s, %s, %s)',
            [$conversationId, 'user', $message],
        );

        $payload = [
            'message' => $message,
            'party_size' => (int) ($input['party_size'] ?? 2),
            'budget' => (float) ($input['budget'] ?? 0),
            'dietary' => (string) ($input['dietary'] ?? ''),
            'conversation_id' => $conversationId,
        ];

        $chance = curl_init(self::baseUrl() . '/api/ai/recommend');
        curl_setopt_array($chance, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-Internal-Token: ' . (Env::get('AI_INTERNAL_TOKEN', '') ?? ''),
            ],
            CURLOPT_TIMEOUT => Env::getInt('AI_TIMEOUT', 20) ?: 20,
        ]);
        $raw = curl_exec($chance);
        $status = curl_getinfo($chance, CURLINFO_RESPONSE_CODE);
        $error = curl_error($chance);
        curl_close($chance);

        if ($raw === false || $status < 200 || $status >= 300) {
            Logger::warning('AI service call failed', ['status' => $status, 'error' => $error]);
            Database::execute(
                'INSERT INTO ai_messages (conversation_id, role, content, model, fallback_used) VALUES (%s, %s, %s, %s, 1)',
                [$conversationId, 'assistant', 'Hiện tại không kết nối được dịch vụ AI. Bạn có thể liên hệ lễ tân để được tư vấn.', 'fallback'],
            );
            return [
                'success' => true,
                'fallback' => true,
                'answer' => 'Hiện tại không kết nối được dịch vụ AI. Bạn có thể liên hệ lễ tân để được tư vấn.',
                'model' => 'fallback',
                'conversation_id' => $conversationId,
            ];
        }

        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            $decoded = ['success' => false, 'error' => 'Invalid AI response'];
        }
        $answer = (string) ($decoded['answer'] ?? 'Xin lỗi, chưa có phản hồi.');
        Database::execute(
            'INSERT INTO ai_messages (conversation_id, role, content, prompt_tokens, response_tokens, latency_ms, model, fallback_used)
             VALUES (%s, %s, %s, %s, %s, %s, %s, %s)',
            [
                $conversationId,
                'assistant',
                $answer,
                isset($decoded['prompt_tokens']) ? (int) $decoded['prompt_tokens'] : null,
                isset($decoded['response_tokens']) ? (int) $decoded['response_tokens'] : null,
                isset($decoded['latency_ms']) ? (int) $decoded['latency_ms'] : null,
                (string) ($decoded['model'] ?? 'unknown'),
                empty($decoded['fallback']) ? 0 : 1,
            ],
        );
        Database::execute('UPDATE ai_conversations SET updated_at = NOW() WHERE id = %s', [$conversationId]);

        return [
            'success' => true,
            'fallback' => !empty($decoded['fallback']),
            'answer' => $answer,
            'model' => (string) ($decoded['model'] ?? 'unknown'),
            'conversation_id' => $conversationId,
            'latency_ms' => isset($decoded['latency_ms']) ? (int) $decoded['latency_ms'] : null,
            'tokens' => [
                'prompt' => isset($decoded['prompt_tokens']) ? (int) $decoded['prompt_tokens'] : null,
                'response' => isset($decoded['response_tokens']) ? (int) $decoded['response_tokens'] : null,
            ],
        ];
    }

    public static function history(int $userId, int $limit = 50): array
    {
        return Database::fetchAll(
            'SELECT c.id, c.title, c.created_at, c.updated_at,
                    (SELECT content FROM ai_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_message,
                    (SELECT COUNT(*) FROM ai_messages m WHERE m.conversation_id = c.id) AS message_count
             FROM ai_conversations c
             WHERE c.user_id = %s
             ORDER BY c.updated_at DESC
             LIMIT %s',
            [$userId, $limit],
        );
    }

    public static function messages(int $conversationId, int $userId): array
    {
        $owner = Database::fetchOne('SELECT user_id FROM ai_conversations WHERE id = %s', [$conversationId]);
        if ($owner === null || (int) $owner['user_id'] !== $userId) {
            return [];
        }
        return Database::fetchAll(
            'SELECT id, role, content, model, fallback_used, latency_ms, created_at
             FROM ai_messages WHERE conversation_id = %s ORDER BY id ASC',
            [$conversationId],
        );
    }
}
