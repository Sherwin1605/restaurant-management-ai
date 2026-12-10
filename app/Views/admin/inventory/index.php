<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h4 mb-0">Tồn kho nguyên liệu</h1>
        <p class="text-muted small mb-0">Theo dõi tồn kho, mức tối thiểu và hạn sử dụng.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= url('/admin/inventory/movements') ?>">Biến động</a>
        <a class="btn btn-app" href="<?= url('/admin/inventory?low=1') ?>">Xem thấp</a>
    </div>
</div>

<div class="card app-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Nguyên liệu</th><th>ĐV</th><th>Tồn kho</th><th>Min</th><th>Trạng thái</th><th>Hạn sử dụng</th><th>Nhà cung cấp</th></tr></thead>
                <tbody>
                <?php foreach ($ingredients as $row): ?>
                    <tr>
                        <td><?= e((string) ($row['name'] ?? '')) ?></td>
                        <td><?= e((string) ($row['unit'] ?? '')) ?></td>
                        <td><?= e((string) ($row['stock_qty'] ?? 0)) ?></td>
                        <td><?= e((string) ($row['min_stock'] ?? 0)) ?></td>
                        <td><?= status_badge((int) ($row['is_low'] ?? 0) === 1 ? 'warning' : 'active') ?></td>
                        <td><?= e(format_date($row['expiry_date'] ?? null)) ?></td>
                        <td><?= e((string) ($row['supplier_name'] ?? '—')) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
