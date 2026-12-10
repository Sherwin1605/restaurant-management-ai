<div class="row g-4">
    <div class="col-lg-7">
        <div class="card app-card overflow-hidden">
            <div class="menu-thumb menu-thumb-large"><?= e(strtoupper(substr((string) ($item['name'] ?? 'M'), 0, 1))) ?></div>
            <div class="card-body">
                <div class="small text-muted mb-2"><?= e((string) ($item['category_name'] ?? 'Món')) ?></div>
                <h1 class="h2 mb-2"><?= e((string) ($item['name'] ?? '')) ?></h1>
                <p class="fs-5 text-muted"><?= e((string) ($item['description'] ?? '')) ?></p>
                <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
                    <span class="fs-4 fw-bold text-app"><?= e(format_money($item['price'] ?? 0)) ?></span>
                    <?php if (!empty($item['prep_time'])): ?><span class="badge text-bg-light border">Chuẩn bị ~<?= (int) $item['prep_time'] ?> phút</span><?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-app" href="<?= url('/bookings/create') ?>">Đặt bàn ăn món này</a>
                    <a class="btn btn-outline-app" href="<?= url('/ai') ?>">Hỏi AI gợi ý</a>
                    <a class="btn btn-link text-decoration-none" href="<?= url('/menu') ?>">← Xem thực đơn</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card app-card mb-3">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Nguyên liệu chính</h2>
                <?php if ($ingredients === []): ?>
                    <p class="text-muted mb-0">Món này chưa được mô tả nguyên liệu.</p>
                <?php else: ?>
                    <ul class="list-unstyled mb-0">
                        <?php foreach ($ingredients as $ingredient): ?>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span><?= e((string) ($ingredient['name'] ?? '')) ?></span>
                                <span class="text-muted"><?= e((string) ($ingredient['quantity'] ?? '')) ?> <?= e((string) ($ingredient['unit'] ?? '')) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="card app-card">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Món tương tự</h2>
                <?php if ($related === []): ?>
                    <p class="text-muted mb-0">Chưa có món tương tự.</p>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <?php foreach ($related as $relatedItem): ?>
                            <a class="d-flex justify-content-between align-items-center p-2 border rounded text-decoration-none text-reset" href="<?= url('/menu/' . (int) ($relatedItem['id'] ?? 0)) ?>">
                                <span><?= e((string) ($relatedItem['name'] ?? '')) ?></span>
                                <span class="text-app fw-bold"><?= e(format_money($relatedItem['price'] ?? 0)) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
