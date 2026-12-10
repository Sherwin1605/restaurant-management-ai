# Restaurant Management & AI

Hệ thống web quản lý nhà hàng tích hợp đặt bàn/booking trực tuyến, thanh toán online qua SePay và trợ lý AI thực đơn (Gemini + FastAPI). Đồ án tốt nghiệp H01 — ICTU.

## Công nghệ

- PHP 8.x MVC tự viết (Router, Controller, Model, View) + PDO/MySQL 8 + Composer Autoload.
- Bootstrap 5.3 + JavaScript (responsive, accessible) + Chart.js cho báo cáo.
- REST API PHP (`/api/*`) cho khách/admin và proxy AI.
- FastAPI (Python) cho dịch vụ AI, gọi Gemini API; RAG/embeddings cho gợi ý thực đơn.
- SePay SDK (`sepay/sepay-pg`) cho checkout và webhook IPN (ký hiệu/idempotency).

## Cấu trúc chính

```
app/                 MVC: Core, Controllers, Models, Services, Views
public/              Front controller, router local, assets
api/                 REST API (dùng cùng app/bootstrap.php)
backend/             FastAPI AI service (FastAPI, Gemini, RAG, knowledge base)
database/            schema.sql, seed.py dữ liệu demo
tools/               PHP/MySQL/Composer portable cho môi trường local (không commit)
vendor/              Composer dependencies (không commit; chạy composer install)
```

## Yêu cầu

- PHP 8.2+ với extensions `pdo_mysql`, `mbstring`, `curl`, `openssl`, `fileinfo`, `gd/intl/zip` (nếu dùng upload/chart).
- MySQL 8.0+/8.4, database `restaurant_management_ai`.
- Composer 2.
- Python 3.11+ chỉ khi chạy dịch vụ AI FastAPI.
- Tuỳ chọn: API key Gemini, thông tin SePay (merchant ID/secret key/webhook secret) trong `.env`.

## Cài đặt & chạy

```bat
cd restaurant-management-ai
composer install

:: Import schema và nạp dữ liệu demo (MySQL đang chạy, DB đã tạo)
mysql -h 127.0.0.1 -P 3306 -u root -p restaurant_management_ai < database\schema.sql
python database\seed.py

:: Cấu hình .env (copy .env.example; KHÔNG commit .env)
:: APP_URL=http://localhost:8000
:: DB_HOST=127.0.0.1  DB_PORT=3306/3307  DB_NAME=restaurant_management_ai
:: DB_USER=demo  DB_PASS=...
:: AI_BASE_URL=http://127.0.0.1:8001
:: GEMINI_API_KEY=... (tuỳ chọn)
:: SEPAY_MERCHANT_ID / SEPAY_SECRET_KEY / SEPAY_WEBHOOK_SECRET (tuỳ chọn)

:: Chạy app (PHP built-in, môi trường dev)
tools\php\php.exe -S 127.0.0.1:8000 -t public public\router.php

:: Chạy dịch vụ AI (terminal khác)
cd backend
python -m venv .venv
.venv\Scripts\activate
pip install -r requirements.txt
uvicorn api.main:app --reload --port 8001
```

Mở `http://localhost:8000`. Nếu dùng PHP/MySQL hệ thống thay vì `tools/`, dùng `php -S` và `DB_PORT=3306`.

Dữ liệu demo được tạo deterministic (seed 42), không dùng dữ liệu nhà hàng thật. Tài khoản demo: `admin@demo.local/Admin123!`, `customer@demo.local/Customer123!`, các tài khoản staff (`kitchen@demo.local/Staff123!`, `receptionist@demo.local/Staff123!`, `cashier@demo.local/Staff123!`), `manager@demo.local/Manager123!`.

## API chính

- `GET /api/health`, `GET /api/menu`, `GET /api/menu/{id}`
- `POST /api/auth/register`, `POST /api/auth/login`, `POST /api/auth/logout`, `GET /api/auth/me`
- `GET/POST /api/bookings`, `GET /api/bookings/{id}`, `POST /api/bookings/{id}/cancel`
- `GET /api/orders/{id}`, `POST /api/ai/recommend`, `GET /api/ai/history`
- Admin: `/api/admin/summary`, `/api/admin/bookings`, `POST /api/admin/bookings/{id}/status`, `/api/admin/orders`, `POST /api/admin/orders/{id}/status`, `/api/admin/inventory`, `POST /api/admin/inventory/movements`, `/api/admin/reports`
- Payment: `POST /api/payments/checkout` (cần invoice thuộc khách), `POST /api/payments/sepay/ipn` (webhook, ký hiệu)

Các endpoint admin cần permission (`booking.manage`, `order.manage`, `report.view`, ...) và CSRF token. Dịch vụ AI gọi FastAPI tại `AI_BASE_URL`; nếu FastAPI chưa chạy hoặc Gemini chưa cấu hình, PHP tự về chế độ dự phòng rule-based để demo không chết.

## SePay / Gemini

- SePay: điền `SEPAY_MERCHANT_ID`, `SEPAY_SECRET_KEY`, `SEPAY_WEBHOOK_SECRET` vào `.env`. Chưa cấu hình, `POST /api/payments/checkout` trả 422 `SePay merchant ID/secret key is not configured.`; webhook sai/thiếu chữ ký trả 401. Chạy thử sandbox trước khi production.
- Gemini: điền `GEMINI_API_KEY` (và `GEMINI_MODEL`, `GEMINI_EMBEDDING_MODEL`) trong `.env` root hoặc `backend/.env`; restart FastAPI sau khi đổi. Chưa có key, AI trả lời bằng fallback rule-based (vẫn có gợi ý từ knowledge base).
- Không commit token/key; `.env` trong `.gitignore`.

## Kiểm tra đã chạy (local)

- Các route web chính `/`, `/menu`, `/login`, `/register`, `/bookings`, `/bookings/create`, `/ai`, `/ai/history`, `/profile`, `/admin/...` trả 200, không fatal error.
- API `/api/health`, `/api/menu`, `/api/auth/login`, `/api/auth/register`, `/api/ai/recommend`, `/api/admin/*` trả 200/201 theo đúng luồng; tạo/hủy đặt bàn và cập nhật trạng thái admin đã thử.
- `/api/payments/checkout` với invoice 75 trả 422 vì chưa cấu hình SePay (mục tiêu khi người dùng điền credentials); webhook thiếu chữ ký trả 401.
- Chưa kiểm tra: gọi Gemini live (cần key), SePay sandbox end-to-end (cần merchant/webhook), deploy Vercel thật (đã thêm cấu hình, cần account/CLI và kiểm tra log).

## Triển khai

- Môi trường production: web server (Apache/Nginx) rewrite toàn bộ request về `public/index.php` (web) hoặc `api/index.php` (API), chặn trực tiếp `app/`, `database/`, `vendor/`, `tools/`, `.env`.
- PHP built-in chỉ dùng cho dev. Vercel cần 2 project (web Container root `/`, AI root `backend`) + MySQL quản lý ngoài; đã có `Dockerfile.vercel`, `Caddyfile`, `.dockerignore`, `backend/vercel.json`, session MySQL, log/upload guard. Xem `DEPLOY.md` cho env/schema/troubleshooting. Chưa deploy/verify thật; không dùng `tools/mysql` local.
- Backup `database/schema.sql`/`seed.py` và cấu hình; giữ secret ngoài repo.

## Giấy phép

Xem `LICENSE`.