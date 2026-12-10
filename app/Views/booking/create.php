<div class="row g-4">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4">
                <h1 class="h3 mb-1">Đặt bàn/tiệc</h1>
                <p class="text-muted mb-4">Chọn khung giờ và số khách. Hệ thống kiểm tra trùng bàn; đặt cọc cho tiệc từ 6 khách.</p>
                <form method="post" action="<?= url('/bookings') ?>" class="row g-3" id="bookingForm">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label class="form-label" for="reservation_date">Ngày đặt</label>
                        <input class="form-control" type="date" id="reservation_date" name="reservation_date" min="<?= e(date('Y-m-d')) ?>" value="<?= e(old('reservation_date', date('Y-m-d'))) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="start_time">Giờ bắt đầu</label>
                        <input class="form-control" type="time" id="start_time" name="start_time" value="<?= e(old('start_time', '18:00')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="end_time">Giờ kết thúc</label>
                        <input class="form-control" type="time" id="end_time" name="end_time" value="<?= e(old('end_time', '20:00')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="party_size">Số khách</label>
                        <input class="form-control" type="number" id="party_size" name="party_size" min="1" max="20" value="<?= e(old('party_size', '2')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="reservation_type">Loại đặt</label>
                        <select class="form-select" id="reservation_type" name="reservation_type">
                            <option value="table" <?= selected(old('reservation_type', 'table'), 'table') ?>>Bàn thường</option>
                            <option value="party" <?= selected(old('reservation_type', 'table'), 'party') ?>>Tiệc/đoàn</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="zone_id">Khu vực (tùy chọn)</label>
                        <select class="form-select" id="zone_id" name="zone_id">
                            <option value="">Tuỳ chọn</option>
                            <?php foreach ($zones as $zone): ?>
                                <option value="<?= (int) ($zone['id'] ?? 0) ?>" <?= selected(old('zone_id'), $zone['id'] ?? 0) ?>><?= e((string) ($zone['name'] ?? '')) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Chọn bàn</label>
                        <div class="row g-2">
                            <?php foreach ($tables as $table): ?>
                                <div class="col-6 col-md-3">
                                    <label class="form-check border rounded p-2 d-flex align-items-center gap-2" data-capacity="<?= (int) ($table['capacity'] ?? 0) ?>">
                                        <input class="form-check-input" type="checkbox" name="table_ids[]" value="<?= (int) ($table['id'] ?? 0) ?>">
                                        <span>Bàn <?= e((string) ($table['table_no'] ?? '')) ?> · <?= (int) ($table['capacity'] ?? 0) ?> khách</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="form-text">Nếu không chọn, hệ thống tự chọn bàn phù hợp. Số khách tối đa 20.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="special_requests">Yêu cầu đặc biệt</label>
                        <textarea class="form-control" id="special_requests" name="special_requests" rows="3" placeholder="Không đậu nếp, chỗ yên tĩnh, sinh nhật..."><?= e(old('special_requests')) ?></textarea>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-info mb-0">
                            Đặt cọc dự kiến: <strong id="depositPreview">0 VND</strong>. Tiệc từ 6 khách có đặt cọc 200.000–500.000 VND; hệ thống sẽ tạo hoá đơn và thanh toán online qua SePay.
                        </div>
                        <button class="btn btn-app btn-lg mt-2" type="submit">Gửi yêu cầu đặt bàn</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card app-card">
            <div class="card-body">
                <h2 class="h5 mb-3">Thông tin đặt bàn</h2>
                <ul class="list-unstyled mb-0 small">
                    <li class="py-2 border-bottom"><strong>Bàn thường:</strong> không đặt cọc, trạng thái chờ xác nhận.</li>
                    <li class="py-2 border-bottom"><strong>Tiệc từ 6 khách:</strong> đặt cọc 200.000–500.000 VND.</li>
                    <li class="py-2"><strong>Chính sách:</strong> hủy trước 2 giờ để không mất đặt cọc (minh hoạ).</li>
                </ul>
            </div>
        </div>
        <div class="card app-card mt-3">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-2">Gợi ý</h2>
                <p class="small text-muted mb-0">Cần gợi ý món theo ngân sách? Dùng <a class="link-app" href="<?= url('/ai') ?>">trợ lý AI</a> trước khi đặt.</p>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const party = document.getElementById('party_size');
    const type = document.getElementById('reservation_type');
    const preview = document.getElementById('depositPreview');
    function update() {
        const n = Number(party ? party.value : 2);
        const isParty = type && type.value === 'party';
        let amount = 0;
        if (isParty || n >= 6) {
            // Demo range: 200k-500k; the server finalizes at submission.
            amount = 200000 + (n % 4) * 50000;
        }
        if (preview) preview.textContent = new Intl.NumberFormat('vi-VN').format(amount) + ' VND';
    }
    if (party) party.addEventListener('change', update);
    if (type) type.addEventListener('change', update);
    update();
})();
</script>
