<?php use App\Core\Auth; use App\Core\Flash; ?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($title ?? 'Đăng nhập') ?> · Restaurant Management & AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="auth-body">
<div class="auth-shell">
    <div class="auth-card">
        <a class="auth-brand" href="<?= url('/') ?>">🍽 Restaurant <span>&amp; AI</span></a>
        <?php $flashes = Flash::all(); ?>
        <?php if (isset($flashes['errors'])): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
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
        <?= $content ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
