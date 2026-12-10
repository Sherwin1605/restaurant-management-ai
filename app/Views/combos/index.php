<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <span class="badge app-badge mb-2">Combo tiệc &amp; gia đình</span>
        <h1 class="h2 mb-2">Combo</h1>
        <p class="text-muted mb-0">
            Các combo thực tế từ thực đơn, kèm mô tả, số người phù hợp và thành phần.
            Giá combo là giá bán cho toàn bộ combo, không phải giá mỗi người.
        </p>
    </div>
    <span class="badge text-bg-light border"><?= count($combos) ?> combo</span>
</div>

<?php $segmentLabels = [
    'medium' => 'Tầm trung',
    'premium' => 'Cao cấp',
    'vip' => 'VIP',
]; ?>

<?php if ($combos === []): ?>
    <div class="card app-card p-4 text-center text-muted">Chưa có combo nào để hiển thị.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($combos as $combo): ?>
            <?php
                $comboId = (int) ($combo['id'] ?? 0);
                $components = $itemsByCombo[$comboId] ?? [];
                $segment = (string) ($combo['segment'] ?? 'medium');
                $segmentLabel = $segmentLabels[$segment] ?? ucfirst($segment);
                $minPeople = (int) ($combo['min_people'] ?? 1);
                $maxPeople = (int) ($combo['max_people'] ?? $minPeople);
                $people = $minPeople === $maxPeople
                    ? $minPeople . ' người'
                    : $minPeople . '–' . $maxPeople . ' người';
            ?>
                <div class="col-12 col-lg-6">
                    <div class="card app-card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge text-bg-light border"><?= e($combo['code'] ?? '') ?></span>
                                <span class="badge text-bg-primary"><?= e($segmentLabel) ?></span>
                            </div>
                            <h2 class="h5 card-title mb-2"><?= e((string) ($combo['name'] ?? '')) ?></h2>
                            <p class="small text-muted flex-grow-1"><?= e((string) ($combo['description'] ?? '')) ?></p>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge text-bg-light border"><?= e(format_money((float) ($combo['price'] ?? 0))) ?></span>
                                <span class="badge text-bg-light border"><?= e($people) ?></span>
                                <?php if (!empty($combo['style'])): ?>
                                    <span class="badge text-bg-light border"><?= e((string) ($combo['style'] ?? '')) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <div class="small text-uppercase text-muted mb-2">Thành phần</div>
                                <?php if ($components === []): ?>
                                    <div class="small text-muted">Combo chưa có danh sách thành phần.</div>
                                <?php else: ?>
                                    <ul class="list-unstyled mb-0 small">
                                        <?php foreach ($components as $component): ?>
                                            <?php
                                                $menuItemId = !empty($component['menu_item_id']) ? (int) ($component['menu_item_id'] ?? 0) : 0;
                                                $menuActive = (int) ($component['menu_is_active'] ?? 1) === 1;
                                                $componentName = (string) ($component['resolved_name'] ?? ($component['item_name'] ?? ''));
                                                $note = trim((string) ($component['note'] ?? ''));
                                                $quantity = (int) ($component['quantity'] ?? 1);
                                                $quantityText = $quantity > 1 ? ' x' . $quantity : '';
                                            ?>
                                                <li class="d-flex justify-content-between gap-2 py-1 border-bottom">
                                                    <span>
                                                        <?php if ($menuItemId > 0 && $menuActive): ?>
                                                            <a class="link-app text-decoration-none" href="<?= url('/menu/' . $menuItemId) ?>"><?= e($componentName) ?></a>
                                                        <?php else: ?>
                                                            <?= e($componentName) ?>
                                                        <?php endif; ?>
                                                        <?php if ($note !== ''): ?>
                                                            <span class="text-muted">— <?= e($note) ?></span>
                                                        <?php endif; ?>
                                                    </span>
                                                    <?php if ($quantityText !== ''): ?>
                                                        <span class="text-muted"><?= e($quantityText) ?></span>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($combo['occasion'])): ?>
                                <div class="small text-muted mb-3">
                                    <span class="text-uppercase">Dịp phù hợp:</span> <?= e((string) ($combo['occasion'] ?? '')) ?>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a class="btn btn-app btn-sm" href="<?= url('/bookings/create') ?>">Đặt bàn/tiệc</a>
                                <a class="btn btn-outline-app btn-sm" href="<?= url('/ai') ?>">Hỏi AI gợi ý</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
    </div>
<?php endif; ?>
