<?php use App\Core\Auth; use App\Core\Flash; ?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Admin') ?> · Restaurant Management & AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="<?= url('/admin') ?>">🍽 Admin <span>AI</span></a>
        <nav class="nav flex-column">
            <a class="nav-link" href="<?= url('/admin') ?>">Bảng điều khiển</a>
            <a class="nav-link" href="<?= url('/admin/menu') ?>">Thực đơn</a>
            <a class="nav-link" href="<?= url('/admin/bookings') ?>">Đặt bàn/tiệc</a>
            <a class="nav-link" href="<?= url('/admin/orders') ?>">Đơn hàng</a>
            <a class="nav-link" href="<?= url('/admin/staff') ?>">Nhân sự</a>
            <a class="nav-link" href="<?= url('/admin/staff/shifts') ?>">Phân công ca</a>
            <a class="nav-link" href="<?= url('/admin/inventory') ?>">Tồn kho</a>
            <a class="nav-link" href="<?= url('/admin/reports') ?>">Báo cáo</a>
            <a class="nav-link" href="<?= url('/admin/settings') ?>">Trang chủ</a>
            <hr>
            <a class="nav-link" href="<?= url('/') ?>">← Về site</a>
        </nav>
        <div class="admin-user">
            <div class="small text-muted">Đăng nhập as</div>
            <div><?= e(current_user_name()) ?></div>
            <div class="small text-muted"><?= e(current_user_role()) ?></div>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <h1 class="h4 mb-0"><?= e($pageTitle ?? 'Quản trị') ?></h1>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="<?= url('/') ?>">Site</a>
                <form method="post" action="<?= url('/logout') ?>" class="m-0">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit">Đăng xuất</button>
                </form>
            </div>
        </header>
        <?php $flashes = Flash::all(); ?>
        <?php if (isset($flashes['errors'])): ?>
            <div class="alert alert-danger">
                <strong>Vui lòng kiểm tra các lỗi sau:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ((array) $flashes['errors'] as $field => $messages): ?>
                        <?php foreach ((array) $messages as $message): ?><li><?= e((string) $message) ?></li><?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php foreach ($flashes as $type => $message): ?>
            <?php if ($type === 'errors') { continue; } ?>
            <div class="alert alert-<?= e(in_array($type, ['success', 'danger', 'warning', 'info'], true) ? $type : 'info') ?> mb-0"><?= e((string) $message) ?></div>
        <?php endforeach; ?>
        <main class="admin-content">
            <?= $content ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
