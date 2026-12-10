<?php use App\Core\Auth; use App\Core\Flash; ?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Restaurant Management & AI') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="app-body">
<nav class="navbar navbar-expand-lg app-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('/') ?>">🍽 <span>Restaurant</span> &amp; AI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= url('/menu') ?>">Thực đơn</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= url('/combos') ?>">Combo</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= url('/bookings/create') ?>">Đặt bàn/tiệc</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('/ai') ?>">Tư vấn AI</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('/bookings') ?>">Đặt của tôi</a></li>
            </ul>
            <?php if (Auth::check()): ?>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <?php if (can('report.view')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= url('/admin') ?>">Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e(current_user_name()) ?> <span class="text-muted">(<?= e(current_user_role()) ?>)</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= url('/profile') ?>">Hồ sơ</a></li>
                            <li><a class="dropdown-item" href="<?= url('/ai/history') ?>">Lịch sử AI</a></li>
                            <?php if (can('report.view')): ?><li><a class="dropdown-item" href="<?= url('/admin') ?>">Bảng điều khiển</a></li><?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= url('/logout') ?>">
                                    <?= csrf_field() ?>
                                    <button class="dropdown-item" type="submit">Đăng xuất</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            <?php else: ?>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?= url('/login') ?>">Đăng nhập</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/register') ?>">Đăng ký</a></li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?php $flashes = Flash::all(); ?>
<?php if (isset($flashes['errors'])): ?>
    <div class="container mt-3">
        <div class="alert alert-danger">
            <strong>Vui lòng kiểm tra các lỗi sau:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ((array) $flashes['errors'] as $field => $messages): ?>
                    <?php foreach ((array) $messages as $message): ?>
                        <li><?= e((string) $message) ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
<?php foreach ($flashes as $type => $message): ?>
    <?php if ($type === 'errors') { continue; } ?>
    <div class="container mt-3">
        <div class="alert alert-<?= e(in_array($type, ['success', 'danger', 'warning', 'info'], true) ? $type : 'info') ?> mb-0"><?= e((string) $message) ?></div>
    </div>
<?php endforeach; ?>

<main class="container py-4 py-lg-5">
    <?= $content ?>
</main>

<footer class="app-footer py-4 mt-5">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> Restaurant Management &amp; AI — đồ án tốt nghiệp H01.<br>
        Dữ liệu minh hoạ cho demo; không phải dữ liệu nhà hàng thật.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
