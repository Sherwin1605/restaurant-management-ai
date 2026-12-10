<div class="row g-4">
    <div class="col-lg-3">
        <div class="card app-card">
            <div class="card-body">
                <h2 class="h6 text-uppercase text-muted mb-3">Hội thoại</h2>
                <a class="btn btn-sm btn-outline-app w-100 mb-3" href="<?= url('/ai') ?>">+ Cuộc mới</a>
                <?php if ($conversations === []): ?>
                    <p class="small text-muted mb-0">Chưa có hội thoại nào.</p>
                <?php else: ?>
                    <div class="d-grid gap-2">
                        <?php foreach ($conversations as $conversation): ?>
                            <div class="border rounded p-2 <?= $active_conversation_id && (int) ($conversation['id'] ?? 0) === (int) $active_conversation_id ? 'bg-light' : '' ?>">
                                <div class="small fw-semibold"><?= e((string) ($conversation['title'] ?? 'Tư vấn')) ?></div>
                                <div class="small text-muted"><?= e(format_date($conversation['updated_at'] ?? null, 'd/m/Y H:i')) ?> · <?= (int) ($conversation['message_count'] ?? 0) ?> tin</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <hr class="my-3">
                <a class="btn btn-sm btn-app w-100" href="<?= url('/ai/history') ?>">Xem lịch sử</a>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="card app-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h1 class="h4 mb-0">Trợ lý thực đơn AI</h1>
                        <p class="text-muted small mb-0">Gemini + RAG/embeddings; gợi ý từ thực đơn và quy tắc của nhà hàng.</p>
                    </div>
                    <span class="badge text-bg-light border">Gemini API</span>
                </div>
                <div id="chatMessages" class="app-chat mb-3">
                    <?php if ($messages === []): ?>
                        <p class="text-muted mb-0">Xin chào! Bạn hãy hỏi về món, combo, ngân sách hoặc nhu cầu dinh dưỡng. Ví dụ: “Gợi ý thực đơn cho 4 người, ngân sách 500k/người, không cay.”</p>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="chat-bubble <?= ($message['role'] ?? '') === 'user' ? 'user' : 'assistant' ?>">
                                <?= nl2br_e((string) ($message['content'] ?? '')) ?>
                                <div class="chat-meta">
                                    <?= e((string) ($message['role'] ?? '')) ?> · <?= e(format_date($message['created_at'] ?? null, 'd/m/Y H:i')) ?>
                                    <?php if (!empty($message['fallback_used'])): ?> · dự phòng<?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div id="aiStatus" class="small text-muted d-none mb-2">Đang trả lời...</div>
                <form id="aiChatForm" class="row g-2">
                    <input type="hidden" id="conversationId" name="conversation_id" value="<?= (int) ($active_conversation_id ?? 0) ?>">
                    <div class="col-12">
                        <label class="form-label small" for="aiMessage">Câu hỏi của bạn</label>
                        <textarea class="form-control" id="aiMessage" name="message" rows="3" placeholder="Hỏi AI về thực đơn, combo, dinh dưỡng..." required></textarea>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small" for="partySize">Số khách</label>
                        <input class="form-control" type="number" id="partySize" name="party_size" min="1" max="20" value="2">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small" for="budget">Ngân sách/người (VND)</label>
                        <input class="form-control" type="number" id="budget" name="budget" min="0" step="10000" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small" for="dietary">Dinh dưỡng</label>
                        <select class="form-select" id="dietary" name="dietary">
                            <option value="">Không có</option>
                            <option value="vegetarian">Chay</option>
                            <option value="vegan">Nhat quan chay</option>
                            <option value="gluten-free">Không gluten</option>
                            <option value="spicy">Cay</option>
                            <option value="allergy">Dị ứng</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-app w-100" type="submit">Gửi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
