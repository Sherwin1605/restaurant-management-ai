<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Đặt bàn/tiệc của tôi</h1>
        <p class="text-muted mb-0">Theo dõi và hủy yêu cầu ở trạng thái chờ/đã xác nhận.</p>
    </div>
    <a class="btn btn-app" href="<?= url('/bookings/create') ?>">Đặt mới</a>
</div>

<?php if ($reservations === []): ?>
    <div class="card app-card p-5 text-center">
        <h2 class="h4 mb-2">Chưa có đặt bàn/tiệc</h2>
        <p class="text-muted mb-3">Đặt bàn/tiệc đầu tiên của bạn ngay.</p>
        <a class="btn btn-app" href="<?= url('/bookings/create') ?>">Đặt bàn/tiệc</a>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($reservations as $reservation): ?>
            <div class="col-12 col-lg-6">
                <div class="card app-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="text-uppercase small text-muted">Mã đặt chỗ</div>
                                <div class="h5 mb-1"><?= e((string) ($reservation['code'] ?? '')) ?></div>
                            </div>
                            <?= status_badge((string) ($reservation['status'] ?? '')) ?>
                        </div>
                        <p class="mb-1"><strong><?= e(format_date($reservation['reservation_date'] ?? null)) ?></strong> · <?= e(substr((string) ($reservation['start_time'] ?? ''), 0, 5)) ?> – <?= e(substr((string) ($reservation['end_time'] ?? ''), 0, 5)) ?></p>
                        <p class="mb-1 small">
                            <?= (int) ($reservation['party_size'] ?? 0) ?> khách ·
                            <?= e((string) ($reservation['reservation_type'] ?? '')) ?> ·
                            <?= e((string) ($reservation['zone_name'] ?? 'Tuỳ chọn')) ?>
                        </p>
                        <p class="mb-1 small">Bàn: <?= e((string) ($reservation['table_nos'] ?? 'Tự động')) ?></p>
                        <p class="mb-1 small">Cọc: <?= e(format_money($reservation['deposit_amount'] ?? 0)) ?> · Đã trả: <?= e(format_money($reservation['deposit_paid'] ?? 0)) ?></p>
                        <?php if (!empty($reservation['special_requests'])): ?>
                            <p class="small text-muted mb-2">Yêu cầu: <?= e((string) $reservation['special_requests']) ?></p>
                        <?php endif; ?>
                        <?php if (in_array($reservation['status'], ['pending', 'confirmed'], true)): ?>
                            <form method="post" action="<?= url('/bookings/' . (int) ($reservation['id'] ?? 0) . '/cancel') ?>" onsubmit="return confirm('Hủy đặt bàn/tiệc này?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">Hủy đặt</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
