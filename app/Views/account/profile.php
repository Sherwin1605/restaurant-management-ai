<div class="row g-4">
    <div class="col-lg-4">
        <div class="card app-card">
            <div class="card-body">
                <h2 class="h5 mb-1"><?= e((string) ($user['full_name'] ?? '')) ?></h2>
                <p class="text-muted small mb-3"><?= e((string) ($user['email'] ?? '')) ?> · <?= e((string) ($user['role'] ?? '')) ?></p>
                <p class="small mb-1"><span class="text-muted">SĐT:</span> <?= e((string) ($customer['phone'] ?? $user['phone'] ?? '')) ?></p>
                <p class="small mb-1"><span class="text-muted">Địa chỉ:</span> <?= e((string) ($customer['address'] ?? '')) ?></p>
                <p class="small mb-0"><span class="text-muted">Ghi chú:</span> <?= e((string) ($customer['note'] ?? '')) ?></p>
            </div>
        </div>
        <div class="card app-card mt-3">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Cập nhật hồ sơ</h2>
                <form method="post" action="<?= url('/profile') ?>" class="vstack gap-2">
                    <?= csrf_field() ?>
                    <input class="form-control" name="full_name" value="<?= e(old('full_name', (string) ($user['full_name'] ?? ''))) ?>" required>
                    <input class="form-control" name="phone" value="<?= e(old('phone', (string) ($customer['phone'] ?? $user['phone'] ?? ''))) ?>">
                    <input class="form-control" name="address" value="<?= e(old('address', (string) ($customer['address'] ?? ''))) ?>" placeholder="Địa chỉ">
                    <textarea class="form-control" name="note" rows="2" placeholder="Ghi chú"><?= e(old('note', (string) ($customer['note'] ?? ''))) ?></textarea>
                    <button class="btn btn-app" type="submit">Lưu hồ sơ</button>
                </form>
            </div>
        </div>
        <div class="card app-card mt-3">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Đổi mật khẩu</h2>
                <form method="post" action="<?= url('/profile/password') ?>" class="vstack gap-2">
                    <?= csrf_field() ?>
                    <input class="form-control" type="password" name="current_password" placeholder="Mật khẩu hiện tại" required>
                    <input class="form-control" type="password" name="password" placeholder="Mật khẩu mới" minlength="8" required>
                    <input class="form-control" type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu mới" minlength="8" required>
                    <button class="btn btn-outline-app" type="submit">Đổi mật khẩu</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card app-card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Đặt bàn/tiệc của tôi</h2>
                    <a class="btn btn-sm btn-app" href="<?= url('/bookings/create') ?>">Đặt mới</a>
                </div>
                <?php if ($reservations === []): ?>
                    <p class="text-muted">Bạn chưa có đặt bàn/tiệc nào.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Mã</th><th>Ngày/giờ</th><th>Số khách</th><th>Trạng thái</th><th>Cọc</th></tr></thead>
                            <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td><?= e((string) ($reservation['code'] ?? '')) ?></td>
                                    <td><?= e(format_date($reservation['reservation_date'] ?? null)) ?> <?= e(substr((string) ($reservation['start_time'] ?? ''), 0, 5)) ?></td>
                                    <td><?= (int) ($reservation['party_size'] ?? 0) ?></td>
                                    <td><?= status_badge((string) ($reservation['status'] ?? '')) ?></td>
                                    <td><?= e(format_money($reservation['deposit_paid'] ?? 0)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="card app-card">
            <div class="card-body">
                <h2 class="h5 mb-3">Đơn hàng gần đây</h2>
                <?php if ($orders === []): ?>
                    <p class="text-muted">Bạn chưa có đơn hàng nào.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Mã</th><th>Ngày</th><th>Loại</th><th>Trạng thái</th><th>Tổng</th></tr></thead>
                            <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?= e((string) ($order['code'] ?? '')) ?></td>
                                    <td><?= e(format_date($order['created_at'] ?? null, 'd/m/Y H:i')) ?></td>
                                    <td><?= e((string) ($order['order_type'] ?? '')) ?></td>
                                    <td><?= status_badge((string) ($order['status'] ?? '')) ?></td>
                                    <td><?= e(format_money($order['total'] ?? 0)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
