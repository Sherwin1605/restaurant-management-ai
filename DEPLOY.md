# Deploy lên Vercel

Repo đã có `vercel.json` để deploy **1 project Vercel với 2 service** (Vercel Services, Beta):

- `app`: root `.`, runtime `container`, entrypoint `Dockerfile.vercel`, public `/(.*)`; PHP + API; binding `AI_BASE_URL` -> `backend`.
- `backend`: root `backend`, FastAPI `api.main:app`, **private** (không rewrite public); Gemini/RAG.
- `app` gọi `backend` qua binding nội bộ; PHP xử lý `/api/*`; **không** route `/api/*` sang `backend` vì PHP còn nhiều API khác.
- `AI_BASE_URL` do binding inject; `AI_INTERNAL_TOKEN` là env chia sẻ (không phải binding).

Chưa deploy/verify thật trên Vercel trong đợt này; cấu hình dựa trên tài liệu Vercel Services (2026). Nếu không dùng Services, fallback 2 project ở mục 2/3.

## Kiến trúc 1 project

```
Vercel project (Services)
├─ app (container PHP/FrankenPHP)
│  ├─ public: /(.*)
│  └─ binding: AI_BASE_URL -> backend (private)
└─ backend (FastAPI api.main:app)
   ├─ private, không public
   └─ Gemini/RAG
```

## 0. Cấu hình 1 project Services (đang dùng trong `vercel.json`)

1. Import repo vào Vercel, đặt project/framework là **Services**.
2. `vercel.json` khai báo:
   - `app`: root `.`, runtime `container`, entrypoint `Dockerfile.vercel`, binding `AI_BASE_URL` -> `backend`, public `/(.*)`.
   - `backend`: root `backend`, framework `fastapi`, entrypoint `api.main:app`, private (không rewrite public).
3. Env của `app`: `APP_URL`, `APP_ENV=production`, `APP_DEBUG=0`, `APP_HTTPS=1`, `APP_TIMEZONE`, `DB_*`, `SEPAY_*`, `AI_INTERNAL_TOKEN`. Env của `backend`: `GEMINI_API_KEY`, `GEMINI_MODEL=gemini-3.5-flash-lite`, `GEMINI_EMBEDDING_MODEL=gemini-embedding-2`, `AI_INTERNAL_TOKEN` (cùng giá trị).
4. `AI_BASE_URL` do binding inject — **không set tay**. `AI_INTERNAL_TOKEN` không phải binding; đặt cùng giá trị ở cả hai service. `GEMINI_API_KEY` chỉ cần ở `backend`; nếu project env dùng chung, `app` cũng thấy nhưng không dùng.
5. PostgreSQL quản lý ngoài + import schema (có bảng `sessions`); Sepay webhook trỏ `https://<web>/api/payments/sepay/ipn`.
6. Test: `/api/health` và `/api/menu` (PHP), login/admin, `/ai` (gọi `backend` qua binding), tạo/hủy booking. `backend` private; test qua app/log, không cần URL công khai.
7. Lưu ý: Services Beta; mỗi service build riêng, cùng deployment/rollback, nhưng mỗi service chịu limit function. `backend/vercel.json` có `maxDuration: 60`; cần kiểm tra cách áp dụng trong cấu hình Services (nếu cần, đặt maxDuration cho service `backend`). Upload/log/session vẫn như mục 5.

## 1. PostgreSQL quản lý ngoài

Vercel không có database quản lý. Dùng dịch vụ PostgreSQL 16/17 compatible (Neon, Supabase, Railway, RDS, ...). Cần:

- Database `restaurant_management_ai`, user có quyền CREATE/INSERT/UPDATE/DELETE/SELECT.
- Kết nối outbond 5432 (hoặc cổng provider); SSL nếu provider yêu cầu.
- Import schema:

```bash
psql -h <DB_HOST> -p <DB_PORT> -U <DB_USER> -d <DB_NAME> -f database/schema.sql
```

Schema đã có bảng `sessions` cho handler session. Nếu DB cũ chưa có, chạy riêng `CREATE TABLE IF NOT EXISTS sessions ...` trong `database/schema.sql`.

Có thể chạy `python database/seed.py` để có dữ liệu demo (deterministic, không phải dữ liệu nhà hàng thật). Với production thật, nên import schema và dùng dữ liệu thật; seed chỉ cho demo.

## 2. Fallback 2 project: AI (FastAPI) trên Vercel

1. Vercel → **Add New → Project** → import `Sherwin1605/restaurant-management-ai`.
2. **Root Directory**: `backend`.
3. Framework preset: để Vercel tự phát hiện FastAPI/Python (hoặc chọn Other/Python; không chọn Next.js).
4. Environment Variables (Production/Preview):
   - `GEMINI_API_KEY`: key Gemini (server-side).
   - `GEMINI_MODEL=gemini-3.5-flash-lite`
   - `GEMINI_EMBEDDING_MODEL=gemini-embedding-2`
   - `AI_INTERNAL_TOKEN=<chuỗi ngẫu nhiên dài, cùng với web project>`
5. Deploy. Ghi lại URL, ví dụ `https://restaurant-ai-xxx.vercel.app`.
6. Test: `https://<ai-url>/api/health` → `gemini_configured` true/false tùy có key; `/api/ai/recommend` với token đúng.

Lưu ý: Vercel Python runtime chạy FastAPI như một function; `backend/vercel.json` đặt `maxDuration: 60`. Không commit `.env`; key lấy trong Settings.

## 3. Fallback 2 project: Web/PHP trên Vercel

1. **Add New → Project** → cùng repo.
2. **Root Directory**: `/` (hoặc trống).
3. Preset: **Container** (Vercel nên tự phát hiện `Dockerfile.vercel`; nếu không, chọn Container/Other và khai báo Dockerfile). Không dùng preset PHP/Node thường.
4. Environment Variables:
   - `APP_URL=https://<web-url>` (không có slash cuối)
   - `APP_ENV=production`
   - `APP_DEBUG=0`
   - `APP_HTTPS=1`
   - `APP_TIMEZONE=Asia/Ho_Chi_Minh`
   - `DB_HOST`, `DB_PORT` (thường 5432 hoặc cổng provider), `DB_NAME=restaurant_management_ai`, `DB_USER`, `DB_PASS`
   - Hoặc đặt `DATABASE_URL=postgresql://user:***@host:port/dbname?sslmode=require`; app tự phân tích URL và ưu tiên biến này hơn các `DB_*`
   - `AI_BASE_URL=https://<ai-url>`
   - `AI_INTERNAL_TOKEN=<cùng giá trị với project ai>`
   - `SEPAY_MODE=sandbox` (ban đầu), `SEPAY_MERCHANT_ID`, `SEPAY_SECRET_KEY`, `SEPAY_WEBHOOK_SECRET`, thông tin tài khoản SePay nếu cần
   - `UPLOAD_MAX_MB=5` (upload hiện bị chặn trên Vercel; chỉ dùng local)
5. Deploy. Log lại URL web.
6. Test:
   - `https://<web-url>/api/health` → JSON success true (qua wrapper `public/index.php` → `api/index.php`)
   - `https://<web-url>/api/menu` → danh sách món
   - Đăng nhập `admin@demo.local/Admin123!` → `/admin` (nếu có seed; nếu chỉ import schema thì chưa có user, cần seed hoặc tạo user)
   - `https://<web-url>/ai` → gọi FastAPI; chưa có Gemini key thì fallback rule-based
   - Tạo/hủy đặt bàn, cập nhật trạng thái admin
   - Sepay: cấu hình webhook `https://<web-url>/api/payments/sepay/ipn` trong SePay, dùng sandbox; `/api/payments/checkout` với invoice thuộc khách

## 4. Biến môi trường và secret

- `.env` không commit; Vercel dùng **Settings → Environment Variables**. `APP_URL`, DB, token, SePay/Gemini là secret.
- `AI_INTERNAL_TOKEN` phải giống nhau ở hai service (cách 1) hoặc hai project (fallback); dùng chuỗi ngẫu nhiên (không dùng giá trị demo).
- `GEMINI_API_KEY` chỉ cần ở project AI; PHP chỉ proxy. Nếu đặt ở cả hai, không hại nhưng không cần.
- Sepay webhook secret chỉ ở project web (PHP xử lý IPN).
- Sau khi đổi env, redeploy (Vercel không tự áp dụng cho deployment đang chạy).

## 5. Session, log, upload

- **Session**: `app/Core/DatabaseSessionHandler.php` lưu session trong PostgreSQL bảng `sessions`; cần table có trong DB (đã thêm schema). Không dùng file session.
- **Log**: `Logger` vẫn ghi file nếu writable, đồng thời `error_log` (Vercel/runtime log). Không phụ thuộc file log để chạy.
- **Upload**: `Uploader` chặn upload khi phát hiện môi trường Vercel (`VERCEL`/`VERCEL_ENV`) vì file system không bền. Nếu cần upload ảnh trên Vercel, phải cấu hình object storage (S3/R2/Vercel Blob) và sửa `Uploader`/lưu path; hiện deploy chỉ ổn cho mô hình không upload hoặc upload local.
- **Cron/queue**: không có; các tác vụ nền cần Vercel Cron/Queues hoặc service khác.

## 6. Lỗi thường gặp

- **Build/Container preset không chọn**: kiểm tra Root Directory `/` và `Dockerfile.vercel`/Caddyfile ở root; chọn Container trong dashboard (hoặc dùng `Dockerfile.vercel` để Vercel ưu tiên Container).
- **502**: container không listen đúng `PORT`; `Caddyfile` dùng `:$PORT:80`, `ENV PORT=80`; xem runtime logs.
- **404 `/api/...`**: `public/index.php` phải chuyển `/api/*` sang `api/index.php` (đã sửa); kiểm tra deployment mới/build.
- **DB connection fail**: host/port/user/pass, allowlist IP/provider, database đã import schema, SSL.
- **Login/session fail**: bảng `sessions` tồn tại; `APP_HTTPS=1` trên HTTPS; cookie domain/path; nhiều instance cùng DB.
- **AI 500/fallback**: `AI_BASE_URL` do binding inject (cách 1) hoặc URL AI (fallback 2 project), `AI_INTERNAL_TOKEN` khớp, service `backend` đang chạy, `GEMINI_API_KEY`/model; xem log `backend`. `backend` private, nên test qua `/ai`/log chứ không dựa vào URL công khai.
- **Upload fail**: đúng hạn chế; cần object storage.
- **Composer build fail**: `composer.lock`/PHP version/extensions; Dockerfile cài pdo_pgsql/mbstring; kiểm tra log build.

## 7. Thứ tự kiểm tra nhanh

1. `/api/health` và `/api/menu` (PHP/app); fallback 2 project có thể test `/api/health` AI riêng.
2. Login web (admin/customer), `/admin` hoặc `/bookings`.
3. `/ai` một câu (fallback hoặc Gemini); kiểm tra log service `backend`.
4. Tạo đặt bàn, hủy đặt bàn.
5. Admin cập nhật booking/order, inventory/reports.
6. Sepay sandbox checkout/webhook (nếu đã cấu hình).
7. Kiểm tra session sau khi refresh/đăng nhập lại; upload (chấp nhận bị chặn trên Vercel).

## Lưu ý quan trọng

- Chưa deploy/verify thật trên Vercel trong đợt này; cấu hình dựa trên tài liệu Vercel Container/FrankenPHP và FastAPI (2026). Vercel có thể đổi preset/giới hạn; xem log và điều chỉnh.
- Mặc định dùng 1 project Services (`app` PHP + `backend` FastAPI private, binding `AI_BASE_URL`); fallback 2 project ở mục 2/3 nếu cần deploy/rollback độc lập hoặc Beta chưa phù hợp.
- PostgreSQL phải bền và truy cập được từ Vercel; không dùng database local.
- Demo data/seed không thay thế dữ liệu thật; Sepay/Gemini cần credentials để test đầy đủ.
