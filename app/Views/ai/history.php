<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1 class="h3 mb-0">Lịch sử hội thoại AI</h1>
        <p class="text-muted mb-0">Cuộc trò chuyện của bạn với trợ lý thực đơn.</p>
    </div>
    <a class="btn btn-app" href="<?= url('/ai') ?>">Hỏi AI tiếp</a>
</div>

<?php if ($conversations === []): ?>
    <div class="card app-card p-5 text-center">
        <h2 class="h4 mb-2">Chưa có hội thoại</h2>
        <p class="text-muted mb-3">Hỏi AI lần đầu để bắt đầu.</p>
        <a class="btn btn-app" href="<?= url('/ai') ?>">Hỏi AI</a>
    </div>
<?php else: ?>
    <div class="card app-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Tiêu đề</th><th>Cập nhật</th><th>Số tin</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($conversations as $conversation): ?>
                        <tr>
                            <td><?= e((string) ($conversation['title'] ?? 'Tư vấn')) ?></td>
                            <td><?= e(format_date($conversation['updated_at'] ?? null, 'd/m/Y H:i')) ?></td>
                            <td><?= (int) ($conversation['message_count'] ?? 0) ?></td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-app" href="<?= url('/ai') ?>">Mở</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>
