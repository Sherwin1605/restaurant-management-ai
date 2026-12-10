<div class="row g-4 align-items-end mb-4">
    <div class="col-lg-8">
        <span class="badge app-badge mb-3">Đặt bàn online · Tư vấn AI · Thanh toán SePay</span>
        <h1 class="display-5 fw-bold mb-3">Thực đơn tinh tế, trải nghiệm mượt mà.</h1>
        <p class="lead text-muted mb-4">
            Khám phá thực đơn, đặt bàn/tiệc, nhận gợi ý từ AI và thanh toán online — tất cả trong một hệ thống minh hoạ cho đồ án tốt nghiệp.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-app btn-lg px-4" href="<?= url('/bookings/create') ?>">Đặt bàn/tiệc</a>
            <a class="btn btn-outline-app btn-lg px-4" href="<?= url('/ai') ?>">Hỏi AI tư vấn</a>
            <a class="btn btn-light btn-lg px-4" href="<?= url('/menu') ?>">Xem thực đơn</a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Thông tin nhanh</h2>
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between"><span>Doanh thu hôm nay</span><strong><?= e(format_money_short($stats['revenue_today'] ?? 0)) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Doanh thu tháng</span><strong><?= e(format_money_short($stats['revenue_month'] ?? 0)) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Đơn hôm nay</span><strong><?= (int) ($stats['orders_today'] ?? 0) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Đặt bàn hôm nay</span><strong><?= (int) ($stats['reservations_today'] ?? 0) ?></strong></div>
                    <div class="d-flex justify-content-between"><span>Nguyên liệu sắp hết</span><strong><?= (int) ($stats['low_stock'] ?? 0) ?></strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h3 mb-0">Món nổi bật</h2>
        <a class="link-app text-decoration-none" href="<?= url('/menu') ?>">Xem tất cả →</a>
    </div>
    <div class="row g-3">
        <?php foreach ($featured as $item): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card app-card h-100">
                    <div class="menu-thumb"><?= e(strtoupper(substr((string) ($item['name'] ?? 'M'), 0, 1))) ?></div>
                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted mb-1"><?= e((string) ($item['category_name'] ?? 'Món')) ?></div>
                        <h3 class="h6 card-title mb-1"><?= e((string) ($item['name'] ?? '')) ?></h3>
                        <p class="small text-muted flex-grow-1"><?= e(truncate((string) ($item['description'] ?? ''), 100)) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong><?= e(format_money($item['price'] ?? 0)) ?></strong>
                            <a class="btn btn-sm btn-outline-app" href="<?= url('/menu/' . (int) ($item['id'] ?? 0)) ?>">Chi tiết</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
            </div>
        </section>

        <?php if (!empty($comboFeatured)): ?>
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h3 mb-1">Combo tiệc &amp; gia đình</h2>
                    <p class="text-muted mb-0">Thực đơn combo có sẵn, kèm mô tả và thành phần.</p>
                </div>
                <a class="link-app text-decoration-none" href="<?= url('/combos') ?>">Xem tất cả combo →</a>
            </div>
            <div class="row g-3">
                    <?php
                        $segmentLabels = [
                            'medium' => 'Tầm trung',
                            'premium' => 'Cao cấp',
                            'vip' => 'VIP',
                        ];
                    ?>
                    <?php foreach ($comboFeatured as $combo): ?>
                        <?php
                            $minPeople = (int) ($combo['min_people'] ?? 1);
                            $maxPeople = (int) ($combo['max_people'] ?? $minPeople);
                            $people = $minPeople === $maxPeople ? $minPeople . ' người' : $minPeople . '–' . $maxPeople . ' người';
                            $segmentLabel = $segmentLabels[$combo['segment'] ?? 'medium'] ?? ($combo['segment'] ?? '');
                        ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card app-card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <span class="badge text-bg-light border"><?= e((string) ($combo['code'] ?? '')) ?></span>
                                    <span class="badge text-bg-primary"><?= e($segmentLabel) ?></span>
                                </div>
                                <h3 class="h6 card-title mb-1"><?= e((string) ($combo['name'] ?? '')) ?></h3>
                                <p class="small text-muted flex-grow-1"><?= e(truncate((string) ($combo['description'] ?? ''), 140)) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="fw-bold text-app"><?= e(format_money((float) ($combo['price'] ?? 0))) ?></span>
                                    <span class="small text-muted"><?= e($people) ?></span>
                                </div>
                                <a class="btn btn-sm btn-outline-app w-100 mt-3" href="<?= url('/combos') ?>">Xem combo</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <section class="mb-5">
            <h2 class="h3 mb-3">Khu vực</h2>
    <div class="row g-3">
        <?php foreach ($categories as $category): ?>
            <div class="col-6 col-lg-3">
                <a class="card app-card h-100 text-decoration-none text-reset" href="<?= url('/menu?category=' . (int) ($category['id'] ?? 0)) ?>">
                    <div class="card-body">
                        <div class="h6 mb-1"><?= e((string) ($category['name'] ?? '')) ?></div>
                        <div class="small text-muted">Khám phá món trong khu vực này.</div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="row g-3 mb-5">
    <div class="col-lg-6">
        <div class="card app-card border-0 h-100">
            <div class="card-body p-4">
                <h2 class="h4 mb-2">Đặt bàn hoặc tiệc</h2>
                <p class="text-muted">Chọn ngày, giờ, số khách và khu vực phù hợp. Hệ thống kiểm tra trùng bàn và nhận yêu cầu ngay.</p>
                <a class="btn btn-app" href="<?= url('/bookings/create') ?>">Đặt bàn/tiệc</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card app-card border-0 h-100">
            <div class="card-body p-4">
                <h2 class="h4 mb-2">Tư vấn thực đơn bằng AI</h2>
                <p class="text-muted">Nhập số khách, ngân sách và yêu cầu dinh dưỡng; AI gợi ý món, combo và đồ uống từ thực đơn thực tế.</p>
                <a class="btn btn-outline-app" href="<?= url('/ai') ?>">Hỏi AI</a>
            </div>
        </div>
    </div>
</section>

<section class="app-cta text-center">
    <h2 class="h3 mb-2">Sẵn sàng cho bữa ăn tiếp theo?</h2>
    <p class="text-muted mb-3">Đăng ký tài khoản khách hàng để lưu lịch sử đặt bàn và đơn hàng.</p>
    <div class="d-flex justify-content-center gap-2">
        <a class="btn btn-light btn-lg" href="<?= url('/register') ?>">Đăng ký</a>
        <a class="btn btn-outline-light btn-lg" href="<?= url('/login') ?>">Đăng nhập</a>
    </div>
</section>
