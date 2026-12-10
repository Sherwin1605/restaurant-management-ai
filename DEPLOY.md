# Deploy lên Vercel

Repo hiện **chưa deploy được ngay bằng một project Vercel mặc định** vì:

- PHP là app MVC dùng MySQL, session file, upload file local; Vercel Function/Container không có filesystem bền và không cung cấp MySQL.
- FastAPI AI nằm trong `backend/`, nên nên deploy là một service Python riêng (hoặc dùng Vercel Services).
- Cần cấu hình Container/FrankenPHP cho PHP, Composer, và biến môi trường.

Đã bổ sung `Dockerfile.vercel`, `Caddyfile`, `.dockerignore`, `backend/vercel.json`, handler session bằng MySQL, fallback log, chặn upload local trên Vercel. **Chưa có log/ghi chú deploy thật trên Vercel trong đợt này** — bạn import và deploy theo dưới đây, gửi log nếu có lỗi.

## Kiến trúc đề xuất

```
Vercel project "web"  (Root Directory = /)
  └─ Dockerfile.vercel + Caddyfile (FrankenPHP/PHP 8.4)
  └─ Web + API PHP (/api/* vẫn xử lý bằng api/index.php qua public/index.php)
  └─ Kết nối MySQL quản lý bên ngoài (PlanetScale/Aiven/Railway/MySQL 8 khác)

Vercel project "ai"   (Root Directory = backend)
  └─ FastAPI (api/main.py) + Gemini/RAG
  └─ Biến môi trường GEMINI_API_KEY, AI_INTERNAL_TOKEN
```

Hai project gọi nhau qua URL HTTPS; PHP gọi FastAPI server-side (`AI_BASE_URL`). Không cần mở cổng AI ra công khai nếu dùng Vercel Services/private service; với hai project riêng, đặt `AI_INTERNAL_TOKEN` và chỉ dùng cho server-side.

## 1. MySQL quản lý ngoài

Vercel không có MySQL. Dùng dịch vụ MySQL 8 compatible (PlanetScale, Aiven, Railway, RDS, ...). Cần:

- Database `restaurant_management_ai`, user có quyền CREATE/INSERT/UPDATE/DELETE/SELECT.
- Kết nối outbond 3306 (hoặc cổng provider); SSL nếu provider yêu cầu.
- Import schema:

```bash
mysql -h <DB_HOST> -P <DB_PORT> -u <DB_USER> -p <DB_NAME> < database/schema.sql
```

Schema đã có bảng `sessions` cho handler session. Nếu DB cũ chưa có, chạy riêng `CREATE TABLE IF NOT EXISTS sessions ...` trong `database/schema.sql`.

Có thể chạy `python database/seed.py` để có dữ liệu demo (deterministic, không phải dữ liệu nhà hàng thật). Với production thật, nên import schema và dùng dữ liệu thật; seed chỉ cho demo.

## 2. Project AI (FastAPI) trên Vercel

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

## 3. Project Web/PHP trên Vercel

1. **Add New → Project** → cùng repo.
2. **Root Directory**: `/` (hoặc trống).
3. Preset: **Container** (Vercel nên tự phát hiện `Dockerfile.vercel`; nếu không, chọn Container/Other và khai báo Dockerfile). Không dùng preset PHP/Node thường.
4. Environment Variables:
   - `APP_URL=https://<web-url>` (không có slash cuối)
   - `APP_ENV=production`
   - `APP_DEBUG=0`
   - `APP_HTTPS=1`
   - `APP_TIMEZONE=Asia/Ho_Chi_Minh`
   - `DB_HOST`, `DB_PORT` (thường 3306 hoặc cổng provider), `DB_NAME=restaurant_management_ai`, `DB_USER`, `DB_PASS`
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
- `AI_INTERNAL_TOKEN` phải giống nhau ở hai project; dùng chuỗi ngẫu nhiên (không dùng giá trị demo).
- `GEMINI_API_KEY` chỉ cần ở project AI; PHP chỉ proxy. Nếu đặt ở cả hai, không hại nhưng không cần.
- Sepay webhook secret chỉ ở project web (PHP xử lý IPN).
- Sau khi đổi env, redeploy (Vercel không tự áp dụng cho deployment đang chạy).

## 5. Session, log, upload

- **Session**: `app/Core/DatabaseSessionHandler.php` lưu session trong MySQL bảng `sessions`; cần table có trong DB (đã thêm schema). Không dùng file session.
- **Log**: `Logger` vẫn ghi file nếu writable, đồng thời `error_log` (Vercel/runtime log). Không phụ thuộc file log để chạy.
- **Upload**: `Uploader` chặn upload khi phát hiện môi trường Vercel (`VERCEL`/`VERCEL_ENV`) vì file system không bền. Nếu cần upload ảnh trên Vercel, phải cấu hình object storage (S3/R2/Vercel Blob) và sửa `Uploader`/lưu path; hiện deploy chỉ ổn cho mô hình không upload hoặc upload local.
- **Cron/queue**: không có; các tác vụ nền cần Vercel Cron/Queues hoặc service khác.

## 6. Lỗi thường gặp

- **Build/Container preset không chọn**: kiểm tra Root Directory `/` và `Dockerfile.vercel`/Caddyfile ở root; chọn Container trong dashboard (hoặc dùng `Dockerfile.vercel` để Vercel ưu tiên Container).
- **502**: container không listen đúng `PORT`; `Caddyfile` dùng `:$PORT:80`, `ENV PORT=80`; xem runtime logs.
- **404 `/api/...`**: `public/index.php` phải chuyển `/api/*` sang `api/index.php` (đã sửa); kiểm tra deployment mới/build.
- **DB connection fail**: host/port/user/pass, allowlist IP/provider, database đã import schema, SSL.
- **Login/session fail**: bảng `sessions` tồn tại; `APP_HTTPS=1` trên HTTPS; cookie domain/path; nhiều instance cùng DB.
- **AI 500/fallback**: `AI_BASE_URL` đúng, `AI_INTERNAL_TOKEN` khớp, project AI đang chạy, `GEMINI_API_KEY`/model; xem log project AI.
- **Upload fail**: đúng hạn chế; cần object storage.
- **Composer build fail**: `composer.lock`/PHP version/extensions; Dockerfile cài pdo_mysql/mbstring; kiểm tra log build.

## 7. Thứ tự kiểm tra nhanh

1. `/api/health` web và AI.
2. Login web (admin/customer), `/admin` hoặc `/bookings`.
3. `/ai` một câu (fallback hoặc Gemini).
4. Tạo đặt bàn, hủy đặt bàn.
5. Admin cập nhật booking/order, inventory/reports.
6. Sepay sandbox checkout/webhook (nếu đã cấu hình).
7. Kiểm tra session sau khi refresh/đăng nhập lại; upload (chấp nhận bị chặn trên Vercel).

## Lưu ý quan trọng

- Chưa deploy/verify thật trên Vercel trong đợt này; cấu hình dựa trên tài liệu Vercel Container/FrankenPHP và FastAPI (2026). Vercel có thể đổi preset/giới hạn; xem log và điều chỉnh.
- Hai project riêng là cách đơn giản nhất. Nếu dùng Vercel Services một project, cần cấu hình service bindings/private URL và kiểm tra lại `AI_BASE_URL`/token.
- MySQL phải bền và truy cập được từ Vercel; không dùng `tools/mysql` local.
- Demo data/seed không thay thế dữ liệu thật; Sepay/Gemini cần credentials để test đầy đủ.
