-- ============================================================================
-- Migration: roles/permissions mặc định cho luồng đăng ký
-- Chạy idempotent: an toàn khi bảng đã có dữ liệu.
-- Lý do: DB demo có thể chỉ có role admin, khiến AuthController::store()
-- không tìm thấy role 'customer' và INSERT users thất bại (HTTP 500).
-- ============================================================================

INSERT INTO permissions (slug, description) VALUES
  ('menu.view', 'Xem thực đơn'),
  ('menu.manage', 'Quản lý thực đơn'),
  ('booking.view', 'Xem đặt bàn/tiệc'),
  ('booking.manage', 'Quản lý đặt bàn/tiệc'),
  ('order.view', 'Xem đơn'),
  ('order.manage', 'Quản lý đơn'),
  ('payment.manage', 'Quản lý thanh toán'),
  ('staff.manage', 'Quản lý nhân sự'),
  ('inventory.manage', 'Quản lý tồn kho'),
  ('report.view', 'Xem báo cáo'),
  ('ai.use', 'Sử dụng AI'),
  ('homepage.manage', 'Quản lý trang chủ'),
  ('user.manage', 'Quản lý người dùng')
ON CONFLICT (slug) DO NOTHING;

INSERT INTO roles (name, description) VALUES
  ('customer', 'Khách hàng'),
  ('receptionist', 'Lễ tân'),
  ('cashier', 'Thu ngân'),
  ('kitchen', 'Bếp'),
  ('manager', 'Quản lý'),
  ('admin', 'Quản trị viên')
ON CONFLICT (name) DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'booking.view', 'order.view', 'ai.use'
])
WHERE r.name = 'customer'
ON CONFLICT DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'booking.view', 'booking.manage', 'order.view'
])
WHERE r.name = 'receptionist'
ON CONFLICT DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'order.view', 'order.manage', 'payment.manage', 'report.view'
])
WHERE r.name = 'cashier'
ON CONFLICT DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'order.view'
])
WHERE r.name = 'kitchen'
ON CONFLICT DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'menu.manage', 'booking.view', 'booking.manage',
  'order.view', 'order.manage', 'payment.manage', 'staff.manage',
  'inventory.manage', 'report.view', 'ai.use', 'homepage.manage'
])
WHERE r.name = 'manager'
ON CONFLICT DO NOTHING;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.slug = ANY(ARRAY[
  'menu.view', 'menu.manage', 'booking.view', 'booking.manage',
  'order.view', 'order.manage', 'payment.manage', 'staff.manage',
  'inventory.manage', 'report.view', 'ai.use', 'homepage.manage',
  'user.manage'
])
WHERE r.name = 'admin'
ON CONFLICT DO NOTHING;