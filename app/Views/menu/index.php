<div class="card app-card mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 mb-1">Combo tiệc &amp; gia đình</h2>
            <p class="small text-muted mb-0">Combo có sẵn với giá cả và thành phần riêng; phù hợp nhóm gia đình, bạn bè hoặc tiệc nhỏ.</p>
        </div>
        <a class="btn btn-app btn-sm" href="<?= url('/combos') ?>">Xem các combo</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="card app-card sticky-top" style="top: 90px;">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Lọc thực đơn</h2>
                <form method="get" action="<?= url('/menu') ?>">
                    <div class="mb-3">
                        <label class="form-label small" for="q">Từ khóa</label>
                        <input class="form-control" id="q" name="q" value="<?= e((string) ($filters['q'] ?? '')) ?>" placeholder="Tên món...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small" for="category">Khu vực</label>
                        <select class="form-select" id="category" name="category">
                            <option value="0">Tất cả</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) ($category['id'] ?? 0) ?>" <?= selected($filters['category'] ?? 0, $category['id'] ?? 0) ?>>
                                    <?= e((string) ($category['name'] ?? '')) ?>
                                </option>
                            <?php endforeach; ?>
                                                        <option value="combo" <?= selected($filters['category'] ?? 0, 'combo') ?>>
                                                            Combo (<?= (int) ($comboCount ?? 0) ?>)
                                                        </option>
                                                    </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small" for="max_price">Giá tối đa</label>
                        <input class="form-control" id="max_price" name="max_price" type="number" min="0" step="10000" value="<?= (float) ($filters['max_price'] ?? 0) ?: '' ?>" placeholder="VND">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small" for="sort">Sắp xếp</label>
                        <select class="form-select" id="sort" name="sort">
                            <option value="featured" <?= selected($filters['sort'] ?? 'featured', 'featured') ?>>Nổi bật</option>
                            <option value="price_asc" <?= selected($filters['sort'] ?? '', 'price_asc') ?>>Giá thấp đến cao</option>
                            <option value="price_desc" <?= selected($filters['sort'] ?? '', 'price_desc') ?>>Giá cao đến thấp</option>
                            <option value="name" <?= selected($filters['sort'] ?? '', 'name') ?>>Tên A–Z</option>
                        </select>
                    </div>
                    <button class="btn btn-app w-100" type="submit">Áp dụng</button>
                    <a class="btn btn-link btn-sm w-100 mt-1 text-decoration-none" href="<?= url('/menu') ?>">Đặt lại</a>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0"><?= $showCombos ? 'Combo' : 'Thực đơn' ?></h2>
                    <span class="text-muted small"><?= $showCombos ? count($combos) . ' combo' : count($items) . ' món' ?></span>
                </div>
                <?php if ($showCombos): ?>
                    <?php if ($combos === []): ?>
                        <div class="card app-card p-4 text-center text-muted">Chưa có combo nào để hiển thị.</div>
                    <?php else: ?>
                        <?php $segmentLabels = ['medium' => 'Tầm trung', 'premium' => 'Cao cấp', 'vip' => 'VIP']; ?>
                        <div class="row g-3">
                            <?php foreach ($combos as $combo): ?>
                                <?php
                                    $segment = $segmentLabels[$combo['segment'] ?? 'medium'] ?? ($combo['segment'] ?? '');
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
                                                <span class="badge text-bg-light border"><?= e((string) ($combo['code'] ?? '')) ?></span>
                                                <span class="badge text-bg-primary"><?= e($segment) ?></span>
                                            </div>
                                            <h3 class="h5 card-title mb-2"><?= e((string) ($combo['name'] ?? '')) ?></h3>
                                            <p class="small text-muted flex-grow-1"><?= e((string) ($combo['description'] ?? '')) ?></p>
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <span class="badge text-bg-light border"><?= e(format_money((float) ($combo['price'] ?? 0))) ?></span>
                                                <span class="badge text-bg-light border"><?= e($people) ?></span>
                                                <?php if (!empty($combo['style'])): ?>
                                                    <span class="badge text-bg-light border"><?= e((string) ($combo['style'] ?? '')) ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <a class="btn btn-sm btn-outline-app w-100 mt-auto" href="<?= url('/combos') ?>">Xem combo</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php elseif ($items === []): ?>
                    <div class="card app-card p-4 text-center text-muted">Không tìm thấy món nào phù hợp.</div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($items as $item): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div class="card app-card h-100">
                                    <div class="menu-thumb"><?= e(strtoupper(substr((string) ($item['name'] ?? 'M'), 0, 1))) ?></div>
                                    <div class="card-body d-flex flex-column">
                                        <div class="small text-muted mb-1"><?= e((string) ($item['category_name'] ?? 'Món')) ?></div>
                                        <h3 class="h6 card-title mb-1"><?= e((string) ($item['name'] ?? '')) ?></h3>
                                        <p class="small text-muted flex-grow-1"><?= e(truncate((string) ($item['description'] ?? ''), 110)) ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong><?= e(format_money($item['price'] ?? 0)) ?></strong>
                                            <a class="btn btn-sm btn-outline-app" href="<?= url('/menu/' . (int) ($item['id'] ?? 0)) ?>">Chi tiết</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
    </div>
</div>
