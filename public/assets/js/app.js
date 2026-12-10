(function () {
    'use strict';

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    async function postJson(url, payload) {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify(payload || {}),
        });
        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (error) {
            data = { success: false, error: 'Invalid JSON response', status: response.status };
        }
        if (!response.ok && data.success === undefined) {
            data.success = false;
            data.error = data.error || ('HTTP ' + response.status);
        }
        return data;
    }

    function appendMessage(container, role, content, meta) {
        if (!container) return;
        const wrapper = document.createElement('div');
        wrapper.className = 'chat-bubble ' + (role === 'user' ? 'user' : 'assistant');
        const bubble = document.createElement('div');
        bubble.textContent = content;
        wrapper.appendChild(bubble);
        if (meta) {
            const metaEl = document.createElement('div');
            metaEl.className = 'chat-meta';
            metaEl.textContent = meta;
            wrapper.appendChild(metaEl);
        }
        container.appendChild(wrapper);
        container.scrollTop = container.scrollHeight;
    }

    // AI chat: submit via the REST API and append the server response.
    const aiForm = document.getElementById('aiChatForm');
    if (aiForm) {
        const messages = document.getElementById('chatMessages');
        const input = document.getElementById('aiMessage');
        const conversationId = document.getElementById('conversationId');
        const status = document.getElementById('aiStatus');

        aiForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (!input) return;
            const message = input.value.trim();
            if (!message) return;

            const payload = {
                message: message,
                party_size: Number(document.getElementById('partySize')?.value || 2),
                budget: Number(document.getElementById('budget')?.value || 0),
                dietary: document.getElementById('dietary')?.value || '',
                conversation_id: conversationId ? Number(conversationId.value || 0) : 0,
            };

            appendMessage(messages, 'user', message);
            input.value = '';
            if (status) {
                status.textContent = 'Đang trả lời...';
                status.classList.remove('d-none');
            }

            try {
                const data = await postJson('/api/ai/recommend', payload);
                const answer = data.answer || data.error || 'Xin lỗi, chưa có phản hồi.';
                appendMessage(
                    messages,
                    'assistant',
                    answer,
                    (data.model ? 'Model: ' + data.model : '') + (data.fallback ? ' · Chế độ dự phòng' : '') + (data.latency_ms ? ' · ' + data.latency_ms + ' ms' : '')
                );
                if (data.conversation_id && conversationId) {
                    conversationId.value = data.conversation_id;
                }
                if (status) {
                    status.textContent = data.fallback ? 'Đã trả lời bằng chế độ dự phòng.' : 'Đã trả lời.';
                }
            } catch (error) {
                appendMessage(messages, 'assistant', 'Không kết nối được dịch vụ AI. Vui lòng thử lại.');
                if (status) status.textContent = 'Lỗi kết nối.';
            }
        });
    }

    // Booking: filter tables by party size when the form is rendered.
    const partySizeInput = document.getElementById('party_size');
    if (partySizeInput) {
        const applyCapacity = function () {
            const party = Number(partySizeInput.value || 1);
            document.querySelectorAll('[data-capacity]').forEach(function (label) {
                const capacity = Number(label.dataset.capacity || 0);
                const checkbox = label.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    checkbox.disabled = capacity < party;
                    label.classList.toggle('text-muted', capacity < party);
                }
            });
        };
        partySizeInput.addEventListener('change', applyCapacity);
        applyCapacity();
    }

    // Admin dashboard charts (data injected by the controller as window.appCharts).
    if (window.appCharts && window.chart) {
        const revenue = document.getElementById('revenueChart');
        if (revenue && Array.isArray(window.appCharts.revenueByMonth)) {
            const labels = window.appCharts.revenueByMonth.map(function (row) { return row.month; });
            const values = window.appCharts.revenueByMonth.map(function (row) { return Number(row.revenue) || 0; });
            new Chart(revenue, {
                type: 'line',
                data: { labels: labels, datasets: [{ label: 'Doanh thu (VND)', data: values, borderColor: '#0f6b5c', backgroundColor: 'rgba(15,107,92,0.15)', fill: true, tension: 0.3 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } },
            });
        }
        const status = document.getElementById('bookingStatusChart');
        if (status && Array.isArray(window.appCharts.bookingsByStatus)) {
            new Chart(status, {
                type: 'doughnut',
                data: {
                    labels: window.appCharts.bookingsByStatus.map(function (row) { return row.status; }),
                    datasets: [{ data: window.appCharts.bookingsByStatus.map(function (row) { return Number(row.total); }), backgroundColor: ['#0f6b5c', '#e9a13b', '#2b6cb0', '#c53030', '#718096'] }],
                },
                options: { responsive: true, maintainAspectRatio: false },
            });
        }
    }
})();
