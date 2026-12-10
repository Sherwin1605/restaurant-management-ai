#!/usr/bin/env python3
"""
Seed demo data for the Restaurant Management & AI Assistant project.

This script is a DATA GENERATOR for a demonstration environment. It does not
contain real customer, restaurant or employee data. All names, prices, shifts,
bookings and AI conversations are illustrative and repeatable (seed=42).

Usage:
    python database/seed.py              # reset and seed (default)
    python database/seed.py --no-reset   # insert/update on top of current data

The schema must be imported first:
    psql -h 127.0.0.1 -p 5432 -U demo -d restaurant_management_ai -f database/schema.sql

Environment variables (defaults for the local PostgreSQL):
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_USER=demo
    DB_PASS=demo1234
    DB_NAME=restaurant_management_ai
"""

from __future__ import annotations

import argparse
import datetime as dt
import json
import os
import random
import sys
from psycopg.rows import dict_row
from psycopg.types.json import Jsonb
from typing import Any, Iterable, Sequence

import bcrypt
import psycopg

DB_CONFIG: dict[str, Any] = {
    "host": os.getenv("DB_HOST", "127.0.0.1"),
    "port": int(os.getenv("DB_PORT", "5432")),
    "user": os.getenv("DB_USER", "demo"),
    "password": os.getenv("DB_PASS", "demo1234"),
    "dbname": os.getenv("DB_NAME", "restaurant_management_ai"),
        "sslmode": os.getenv("DB_SSLMODE", "prefer"),
        "autocommit": True,
}

SEED = 42
TODAY = dt.date.today()
RNG = random.Random(SEED)

# ---------------------------------------------------------------------------
# Helpers
# ---------------------------------------------------------------------------


def hash_password(password: str) -> str:
    """Return a PHP-compatible bcrypt hash ($2y$)."""
    raw = bcrypt.hashpw(password.encode("utf-8"), bcrypt.gensalt(rounds=12))
    return raw.decode("ascii").replace("$2b$", "$2y$")


def money(min_value: int, max_value: int) -> float:
    return float(RNG.randint(min_value, max_value))


def money2(min_value: int, max_value: int) -> str:
    return f"{RNG.randint(min_value, max_value)}.00"


def iso_date(days: int) -> str:
    return (TODAY + dt.timedelta(days=days)).isoformat()


def iso_time(hour: int, minute: int = 0) -> str:
    return f"{hour:02d}:{minute:02d}:00"


def add_minutes(value: dt.time, minutes: int) -> dt.time:
    base = dt.datetime.combine(dt.date(1970, 1, 1), value)
    return (base + dt.timedelta(minutes=minutes)).time()


def rows(cursor: psycopg.Cursor, sql: str, args: Sequence[Any] = ()) -> list[tuple]:
    cursor.execute(sql, args)
    return cursor.fetchall()


def one(cursor: psycopg.Cursor, sql: str, args: Sequence[Any] = ()) -> tuple | None:
    cursor.execute(sql, args)
    return cursor.fetchone()


def insert_many(cursor: psycopg.Cursor, sql: str, data: Iterable[Sequence[Any]]) -> int:
    rows_list = list(data)
    if not rows_list:
        return 0
    cursor.executemany(sql, rows_list)
    return len(rows_list)


def reset_tables(cursor: psycopg.Cursor) -> None:
    """Truncate business tables in FK-safe order. Roles/permissions are rebuilt."""
    tables = [
        "notifications",
        "audit_logs",
        "homepage_contents",
        "ai_messages",
        "ai_conversations",
        "sepay_webhook_logs",
        "payments",
        "invoices",
        "order_items",
        "orders",
        "reservation_tables",
        "reservations",
        "stock_movements",
        "menu_embeddings",
        "menu_item_ingredients",
        "ingredients",
        "suppliers",
        "menu_items",
        "menu_categories",
        "tables",
        "zones",
        "shifts",
        "staff",
        "customers",
        "users",
        "role_permissions",
        "permissions",
        "roles",
    ]
    cursor.execute("TRUNCATE TABLE " + ", ".join(tables) + " RESTART IDENTITY CASCADE")


# ---------------------------------------------------------------------------
# Reference data
# ---------------------------------------------------------------------------

ROLES = [
    ("customer", "Khách hàng"),
    ("receptionist", "Lễ tân"),
    ("cashier", "Thu ngân"),
    ("kitchen", "Bếp"),
    ("manager", "Quản lý"),
    ("admin", "Quản trị viên"),
]

PERMISSIONS = [
    ("menu.view", "Xem thực đơn"),
    ("menu.manage", "Quản lý thực đơn"),
    ("booking.view", "Xem đặt bàn/tiệc"),
    ("booking.manage", "Quản lý đặt bàn/tiệc"),
    ("order.view", "Xem đơn"),
    ("order.manage", "Quản lý đơn"),
    ("payment.manage", "Quản lý thanh toán"),
    ("staff.manage", "Quản lý nhân sự"),
    ("inventory.manage", "Quản lý tồn kho"),
    ("report.view", "Xem báo cáo"),
    ("ai.use", "Sử dụng AI"),
    ("homepage.manage", "Quản lý trang chủ"),
    ("user.manage", "Quản lý người dùng"),
]

ROLE_PERMISSIONS = {
    "customer": ["menu.view", "booking.view", "order.view", "ai.use"],
    "receptionist": ["menu.view", "booking.view", "booking.manage", "order.view"],
    "cashier": ["menu.view", "order.view", "order.manage", "payment.manage", "report.view"],
    "kitchen": ["menu.view", "order.view"],
    "manager": [
        "menu.view",
        "menu.manage",
        "booking.view",
        "booking.manage",
        "order.view",
        "order.manage",
        "payment.manage",
        "staff.manage",
        "inventory.manage",
        "report.view",
        "ai.use",
        "homepage.manage",
    ],
    "admin": [
        "menu.view",
        "menu.manage",
        "booking.view",
        "booking.manage",
        "order.view",
        "order.manage",
        "payment.manage",
        "staff.manage",
        "inventory.manage",
        "report.view",
        "ai.use",
        "homepage.manage",
        "user.manage",
    ],
}

ZONES = [
    ("Trong nhà", "Khu vực ưu tiên, 2–12 khách"),
    ("Ban công", "Không gian thoáng, mùa khô đẹp"),
    ("Private room", "Phòng riêng 12–20 khách, tiệc nhỏ"),
]

TABLE_ROWS = [
    ("T01", 2, "Khu bàn viên"),
    ("T02", 2, "Khu bàn viên"),
    ("T03", 4, "Khu bàn viên"),
    ("T04", 4, "Khu bàn viên"),
    ("T05", 4, "Khu bàn viên"),
    ("T06", 6, "Khu bàn viên"),
    ("T07", 6, "Khu bàn viên"),
    ("T08", 8, "Ban công"),
    ("T09", 8, "Ban công"),
    ("T10", 10, "Ban công"),
    ("T11", 12, "Private room"),
    ("T12", 12, "Private room"),
    ("T13", 4, "Ban công"),
    ("T14", 8, "Private room"),
]

CATEGORIES = [
    ("Món chính", "mon-chinh", 10),
    ("Món lẩu/nướng", "lau-nuong", 20),
    ("Món tráng miệng", "tra-mieng", 30),
    ("Đồ uống", "do-uong", 40),
    ("Combo tiệc", "combo-tiec", 50),
]

MAIN_NAMES = [
    "Phở bò tái",
    "Phở bò chín",
    "Bún bò Huế",
    "Bún riêu cua",
    "Bánh mì bò",
    "Bánh mì trứng",
    "Cơm gà âm Hải",
    "Cơm rang dương quý",
    "Bò lá lốt",
    "Bò bia",
    "Bò xào rau muống",
    "Thịt bò nướng sa tế",
    "Gà nướng muối ớt",
    "Gà kho gừng",
    "Gà xào pepper salt",
    "Cá hồi nướng muối tiêu",
    "Cá thu nướng lá chanh",
    "Tôm nướng muối ớt",
    "Tôm hấp nấm",
    "Mực nướng sa tế",
    "Lẩu bò nấm",
    "Lẩu hải sản",
    "Lẩu thái",
    "Gà kho tộ",
    "Heo quay",
    "Heo nướng mật mía",
    "Thịt dê nướng",
    "Đùi gà xào cà chua",
    "Trứng non hấp bía",
    "Bò tái xào hành",
    "Cá lóc nướng trui",
    "Cua rang me",
    "Gà hấp sả",
    "Thắng cợ",
    "Canh chua cá",
    "Canh trút bầu",
    "Rau muống xào tỏi",
    "Đậu hũ sốt cà",
    "Gỏi gà xoài",
    "Bánh xèo tôm nhảy",
    "Gỏi đu đủ",
    "Bò thái",
    "Cá hồi nướng",
    "Gà nướng lá trà",
    "Phở gà",
]

LAU_NAMES = [
    "Lẩu bò khô",
    "Lẩu nấm rơm",
    "Lẩu Thái cay",
    "Lẩu Nhật",
    "Nướng hải sản",
    "Nướng bò",
    "Nướng gà",
    "Nướng heo",
    "Xiên nướng",
    "Bò nướng thơm",
    "Tôm nướng muối tôm",
    "Cua nướng bơ tỏi",
    "Lẩu hải sản nóng",
    "Lẩu rau củ",
    "Lẩu thịt heo",
    "Lẩu gà",
    "Nướng cá",
    "Mực nướng",
    "Sò nướng",
    "Vịt nướng",
]

DESSERT_NAMES = [
    "Chè ba màu",
    "Chè đậu xanh",
    "Bánh flan",
    "Bánh mì ngọt",
    "Kem muối",
    "Sinh tố dưa lưới",
    "Sinh tố xoài",
    "Cà phê muối",
    "Chè chuối",
    "Bánh tráng trộn",
    "Gỏi cuốn",
    "Nem rán",
    "Bánh xèo",
    "Bánh cuốn",
    "Chè bắp",
]

DRINK_NAMES = [
    "Cà phê sữa đá",
    "Cà phê đen đá",
    "Trà đá",
    "Trà tươi",
    "Sinh tố bơ",
    "Nước mía",
    "Nước lọc",
    "Soda chanh",
    "Bia Heineken",
    "Bia San Miguel",
    "Rượu vodka",
    "Champagne",
    "Nước lọc tinh khiết",
    "Juice cam",
    "Smoothie dâu",
]

COMBO_NAMES = [
    "Combo tiệc 20 người",
    "Combo tiệc 50 người",
    "Combo gia đình 4 người",
    "Combo bàn 8 người",
    "Combo tiệc trưa",
]

INGREDIENT_NAMES = [
    # Meat / eggs (16)
    "Thịt bò Thái", "Thịt bò Mỹ", "Thịt bò Việt Nam", "Thịt heo nạc",
    "Thịt heo ba chỉ", "Thịt heo vai", "Thịt gà đùi", "Thịt gà ức",
    "Thịt gà con", "Thịt cừu", "Thịt dê", "Thịt vịt", "Thịt ngỗng",
    "Trứng non", "Trứng gà", "Trứng cua",
    # Seafood (20)
    "Tôm sú", "Tôm đất", "Tôm he", "Cá hồi", "Cá thu", "Cá lóc",
    "Cá trê", "Cá rô", "Cá basa", "Cá ngừ", "Cá cóc", "Mực tươi",
    "Mực khô", "Tôm cháy", "Cua hoàng yến", "Ghẹ", "Sò mược", "Nghêu",
    "Hàu", "Rái",
    # Vegetables / herbs (35)
    "Rau muống", "Xà lách", "Cải xanh", "Cải thảo", "Bầu", "Chuối hột",
    "Dưa leo", "Su su", "Bí đao", "Mướp", "Đu đủ", "Xoài", "Cà chua",
    "Cà rốt", "Hành tây", "Hành lá", "Húng quế", "Bạc hà", "Sả", "Riềng",
    "Gừng", "Nghệ", "Then lông", "Thì là", "Ngò gai", "Rau dền",
    "Rau đay", "Cải ngọt", "Bắp cải", "Broccoli", "Bông cải", "Cà pháo",
    "Ớt chi", "Ớt hiu", "Tiêu",
    # Rice / noodles / bread (20)
    "Gạo tết", "Gạo stard", "Bún tươi", "Bún khô", "Mì gói", "Miến dong",
    "Bánh phở", "Bánh canh", "Bún bò", "Rice paper", "Bánh tráng",
    "Bánh mì", "Bánh mì baguette", "Bánh flan", "Bánh kem", "Kem",
    "Bánh xèo", "Bánh cuốn", "Bánh bao", "Bánh mì sườn",
    # Dairy / fat / dry (25)
    "Sữa tươi", "Sữa đặc", "Sữa chua", "Bơ", "Dầu ô liu", "Dầu ăn",
    "Dầu mắm", "Mật ong", "Muối", "Đường", "Bột năng", "Bột mì",
    "Bột gạo", "Bột bắp", "Sữa bột", "Kem tươi", "Phô mai", "Bơ lúa mì",
    "Dầu dừa", "Nước cốt dừa", "Mật mía", "Hạt sen", "Hạt mè",
    "Đậu phộng", "Đậu xanh",
    # Sauces / spices (20)
    "Nước mắm", "Dấm gạo", "Nước chanh", "Sa tế", "Tương ớt", "Tương đen",
    "Mắm tôm", "Giấm", "Hạt nêm", "Bột ngọt", "Muối i-ốt", "Tương cà",
    "Rau mùi", "Điều vị", "Bột bắp", "Chất keo", "Dầu hạnh nhân",
    "Nước mắm nêm", "Mắm tôm nêm", "Đường thốt nốt",
    # Fruit / nuts / other (14)
    "Xoài", "Chuối", "Dưa lưới", "Cam", "Táo", "Dâu", "Mango",
    "Sapô", "Hạt điều", "Hạt dừa", "Đậu đen", "Đậu Hà Lan", "Ngô", "Kê",
    "Chanh tươi", "Tép tươi",
]

SUPPLIER_NAMES = [
    "Cửa hàng Minh An",
    "Thức ăn sạch Long Thọ",
    "Hải sản Đà Nẵng",
    "Nông sản Sơn La",
    "Bánh mì Hà Nội",
    "Đồ uống Tiến Đạt",
    "Kem & tráng miệng Sa Ve",
    "Mì gạo Bình Minh",
]

USER_ACCOUNTS = [
    ("admin@demo.local", "Admin123!", "Quản trị viên Demo", "admin"),
    ("manager@demo.local", "Manager123!", "Quản lý Demo", "manager"),
    ("receptionist@demo.local", "Staff123!", "Lễ tân Demo", "receptionist"),
    ("cashier@demo.local", "Staff123!", "Thu ngân Demo", "cashier"),
    ("kitchen@demo.local", "Staff123!", "Bếp Demo", "kitchen"),
    ("customer@demo.local", "Customer123!", "Khách hàng Demo", "customer"),
    ("customer2@demo.local", "Customer123!", "Khách hàng Demo 2", "customer"),
]

STAFF_ACCOUNTS = [
    ("receptionist1@demo.local", "Staff123!", "Lễ tân 1", "receptionist", "Lễ tân", "STF001", "2024-03-15"),
    ("receptionist2@demo.local", "Staff123!", "Lễ tân 2", "receptionist", "Lễ tân", "STF002", "2024-06-01"),
    ("cashier1@demo.local", "Staff123!", "Thu ngân 1", "cashier", "Thu ngân", "STF003", "2024-09-10"),
    ("cashier2@demo.local", "Staff123!", "Thu ngân 2", "cashier", "Thu ngân", "STF004", "2025-01-20"),
    ("kitchen1@demo.local", "Staff123!", "Đầu bếp 1", "kitchen", "Đầu bếp", "STF005", "2023-11-05"),
    ("kitchen2@demo.local", "Staff123!", "Đầu bếp 2", "kitchen", "Đầu bếp", "STF006", "2024-02-12"),
    ("kitchen3@demo.local", "Staff123!", "Pha chế 1", "kitchen", "Pha chế", "STF007", "2024-08-08"),
    ("manager@demo.local", "Manager123!", "Quản lý Demo", "manager", "Quản lý", "STF008", "2023-05-22"),
]

PROMPT_TEMPLATES = [
    "Gợi ý món cho {party} khách, ngân sách {budget} VND/người.",
    "Món nào nhẹ bụng cho {party} người?",
    "Thực đơn cho bữa tối {party} khách.",
    "Gợi ý món chay cho {party} khách.",
    "Món nào cay cho {party} khách?",
    "Gợi ý đồ uống kèm món {dish}.",
    "Combo nào phù hợp cho {party} khách?",
    "Món gì tốt cho người yếu tim?",
    "Gợi ý món hấp cho {party} khách.",
    "Thực đơn tiệc cưới {party} khách.",
]


def main() -> int:
    parser = argparse.ArgumentParser(description="Seed demo data for the restaurant project.")
    parser.add_argument("--no-reset", action="store_true", help="Do not truncate tables before seeding.")
    args = parser.parse_args()

    conn = psycopg.connect(**DB_CONFIG)
    try:
        with conn.cursor(row_factory=dict_row) as cur:
            if not args.no_reset:
                reset_tables(cur)

            # Roles, permissions, role_permissions
            for name, description in ROLES:
                cur.execute(
                    "INSERT INTO roles (name, description) VALUES (%s, %s) "
                    "ON CONFLICT (name) DO UPDATE SET description = EXCLUDED.description",
                    (name, description),
                )
            role_ids = {r["name"]: r["id"] for r in rows(cur, "SELECT id, name FROM roles")}

            for slug, description in PERMISSIONS:
                cur.execute(
                    "INSERT INTO permissions (slug, description) VALUES (%s, %s) "
                    "ON CONFLICT (slug) DO UPDATE SET description = EXCLUDED.description",
                    (slug, description),
                )
            permission_ids = {p["slug"]: p["id"] for p in rows(cur, "SELECT id, slug FROM permissions")}

            rp_rows = []
            for role_name, perms in ROLE_PERMISSIONS.items():
                for perm in perms:
                    rp_rows.append((role_ids[role_name], permission_ids[perm]))
            insert_many(
                cur,
                "INSERT INTO role_permissions (role_id, permission_id) VALUES (%s, %s) "
                "ON CONFLICT (role_id, permission_id) DO NOTHING",
                rp_rows,
            )

            # Core users: admin, manager, receptionist, cashier, kitchen, 2 demo customers
            user_ids: dict[str, int] = {}
            for email, password, full_name, role in USER_ACCOUNTS:
                cur.execute(
                    "INSERT INTO users (email, password_hash, full_name, role_id, is_active) "
                    "VALUES (%s, %s, %s, %s, 1) "
                    "ON CONFLICT (email) DO UPDATE SET password_hash = EXCLUDED.password_hash, "
                    "full_name = EXCLUDED.full_name, role_id = EXCLUDED.role_id, is_active = 1",
                    (email, hash_password(password), full_name, role_ids[role]),
                )
                user_id = one(cur, "SELECT id FROM users WHERE email = %s", (email,))["id"]
                user_ids[email] = user_id

            # Staff users and staff records
            staff_ids: list[int] = []
            staff_user_ids: list[int] = []
            for email, password, full_name, role, position, code, hire_date in STAFF_ACCOUNTS:
                cur.execute(
                    "INSERT INTO users (email, password_hash, full_name, role_id, is_active) "
                    "VALUES (%s, %s, %s, %s, 1) "
                    "ON CONFLICT (email) DO UPDATE SET password_hash = EXCLUDED.password_hash, "
                    "full_name = EXCLUDED.full_name, role_id = EXCLUDED.role_id, is_active = 1",
                    (email, hash_password(password), full_name, role_ids[role]),
                )
                user_id = one(cur, "SELECT id FROM users WHERE email = %s", (email,))["id"]
                cur.execute(
                    "INSERT INTO staff (user_id, employee_code, position, hire_date, status) "
                    "VALUES (%s, %s, %s, %s, 'active') "
                    "ON CONFLICT (employee_code) DO UPDATE SET position = EXCLUDED.position, status = 'active'",
                    (user_id, code, position, hire_date),
                )
                staff_id = one(cur, "SELECT id FROM staff WHERE employee_code = %s", (code,))["id"]
                staff_ids.append(staff_id)
                staff_user_ids.append(user_id)

            # Customers: 25 demo customers (customer@, customer2@ ... customer25@)
            customer_ids: list[int] = []
            customer_user_ids: list[int] = []
            for i in range(1, 26):
                email = "customer@demo.local" if i == 1 else (
                    "customer2@demo.local" if i == 2 else f"customer{i}@demo.local"
                )
                full_name = f"Khách hàng Demo {i}"
                phone = f"09{random.randint(1000000, 9999999):07d}"
                cur.execute(
                    "INSERT INTO users (email, phone, password_hash, full_name, role_id, is_active) "
                    "VALUES (%s, %s, %s, %s, %s, 1) "
                    "ON CONFLICT (email) DO UPDATE SET phone = EXCLUDED.phone, full_name = EXCLUDED.full_name, "
                    "role_id = EXCLUDED.role_id, is_active = 1",
                    (email, phone, hash_password("Customer123!"), full_name, role_ids["customer"]),
                )
                user_id = one(cur, "SELECT id FROM users WHERE email = %s", (email,))["id"]
                cur.execute(
                    "INSERT INTO customers (user_id, phone, email, address, note, loyalty_points) "
                    "VALUES (%s, %s, %s, %s, %s, %s) "
                    "ON CONFLICT (user_id) DO UPDATE SET phone = EXCLUDED.phone, email = EXCLUDED.email, "
                    "address = EXCLUDED.address, note = EXCLUDED.note, loyalty_points = EXCLUDED.loyalty_points",
                    (
                        user_id,
                        phone,
                        email,
                        f"Quận 1, TP.HCM, nhà {i} Demo",
                        "Khách hàng minh hoạ cho đồ án.",
                        RNG.randint(0, 5000),
                    ),
                )
                customer_id = one(cur, "SELECT id FROM customers WHERE user_id = %s", (user_id,))["id"]
                customer_ids.append(customer_id)
                customer_user_ids.append(user_id)

            # Zones and tables
            zone_ids: list[int] = []
            for name, description in ZONES:
                cur.execute(
                    "INSERT INTO zones (name, description) VALUES (%s, %s) "
                    "ON CONFLICT (name) DO UPDATE SET description = EXCLUDED.description",
                    (name, description),
                )
                zone_ids.append(one(cur, "SELECT id FROM zones WHERE name = %s", (name,))["id"])

            table_ids: list[int] = []
            for idx, (table_no, capacity, location) in enumerate(TABLE_ROWS):
                zone_id = zone_ids[idx % len(zone_ids)]
                cur.execute(
                    "INSERT INTO tables (zone_id, table_no, capacity, location) "
                    "VALUES (%s, %s, %s, %s) "
                    "ON CONFLICT (zone_id, table_no) DO UPDATE SET capacity = EXCLUDED.capacity, location = EXCLUDED.location",
                    (zone_id, table_no, capacity, location),
                )
                table_ids.append(one(cur, "SELECT id FROM tables WHERE table_no = %s", (table_no,))["id"])

            # Categories
            category_ids: list[int] = []
            for name, slug, _sort in CATEGORIES:
                cur.execute(
                    "INSERT INTO menu_categories (name, slug, sort_order) VALUES (%s, %s, %s) "
                    "ON CONFLICT (slug) DO UPDATE SET name = EXCLUDED.name, sort_order = EXCLUDED.sort_order",
                    (name, slug, _sort),
                )
                category_ids.append(one(cur, "SELECT id FROM menu_categories WHERE slug = %s", (slug,))["id"])

            # Menu items: 100 items
            menu_items: list[tuple[int, str, str, float, int]] = []
            item_specs: list[tuple[int, str, str, float, int]] = []
            for idx, name in enumerate(MAIN_NAMES[:45], start=1):
                item_specs.append((category_ids[0], name, "Món chính, nguyên liệu tươi, chế biến theo yêu cầu.", RNG.randint(60000, 180000), RNG.randint(10, 35)))
            for idx, name in enumerate(LAU_NAMES, start=1):
                item_specs.append((category_ids[1], name, "Lẩu/nướng cho 2–4 người, có thể tăng phần.", RNG.randint(150000, 350000), RNG.randint(20, 45)))
            for idx, name in enumerate(DESSERT_NAMES, start=1):
                item_specs.append((category_ids[2], name, "Món tráng miệng nhẹ, ngọt dịu.", RNG.randint(25000, 60000), RNG.randint(5, 20)))
            for idx, name in enumerate(DRINK_NAMES, start=1):
                item_specs.append((category_ids[3], name, "Đồ uống mát lạnh, phục vụ ngay.", RNG.randint(20000, 90000), RNG.randint(2, 10)))
            for idx, name in enumerate(COMBO_NAMES, start=1):
                item_specs.append((category_ids[4], name, "Combo tiệc/gia đình, báo giá theo số khách.", RNG.randint(250000, 590000), RNG.randint(30, 90)))

            # Exactly 100 items: top up with variants if any list is short.
            variant_pool = [
                (category_ids[0], f"{name} phiên bản", "Món chính, phiên bản trình bày mới.", RNG.randint(60000, 180000), RNG.randint(10, 35))
                for name in MAIN_NAMES[:8]
            ]
            while len(item_specs) < 100:
                item_specs.append(variant_pool[(len(item_specs) - len(MAIN_NAMES[:45])) % len(variant_pool)])
            item_specs = item_specs[:100]

            menu_item_ids: list[int] = []
            for category_id, name, description, price, prep_time in item_specs:
                cur.execute(
                    "INSERT INTO menu_items (category_id, name, description, price, image_path, prep_time, is_active) "
                    "VALUES (%s, %s, %s, %s, NULL, %s, 1) "
                    "ON CONFLICT (name) DO UPDATE SET description = EXCLUDED.description, "
                    "price = EXCLUDED.price, prep_time = EXCLUDED.prep_time, is_active = 1",
                    (category_id, name, description, price, prep_time),
                )
                menu_item_ids.append(one(cur, "SELECT id FROM menu_items WHERE name = %s", (name,))["id"])

            # Suppliers
            supplier_ids: list[int] = []
            for name in SUPPLIER_NAMES:
                cur.execute(
                    "INSERT INTO suppliers (name, phone, email, address, note) "
                    "VALUES (%s, %s, %s, %s, %s) "
                    "ON CONFLICT (name) DO UPDATE SET phone = EXCLUDED.phone, email = EXCLUDED.email, "
                    "address = EXCLUDED.address, note = EXCLUDED.note",
                    (
                        name,
                        f"03{random.randint(1000000, 9999999):07d}",
                        f"mail{random.randint(1, 999)}@example.test",
                        f"Địa chỉ {name} Demo",
                        "Nhà cung cấp minh hoạ.",
                    ),
                )
                supplier_ids.append(one(cur, "SELECT id FROM suppliers WHERE name = %s", (name,))["id"])

            # Ingredients: 150
            ingredient_ids: list[int] = []
            for idx, name in enumerate(INGREDIENT_NAMES, start=1):
                unit = RNG.choice(["kg", "kg", "kg", "l", "l", "cai", "quay", "mu", "chi", "g"])
                stock = round(RNG.uniform(5, 500), 2)
                min_stock = round(RNG.uniform(2, 50), 2)
                expiry = TODAY + dt.timedelta(days=RNG.randint(-30, 400))
                supplier_id = RNG.choice(supplier_ids)
                cur.execute(
                    "INSERT INTO ingredients (name, unit, stock_qty, min_stock, expiry_date, supplier_id) "
                    "VALUES (%s, %s, %s, %s, %s, %s) "
                    "ON CONFLICT (name) DO UPDATE SET stock_qty = EXCLUDED.stock_qty, min_stock = EXCLUDED.min_stock, "
                    "expiry_date = EXCLUDED.expiry_date, supplier_id = EXCLUDED.supplier_id",
                    (name, unit, stock, min_stock, expiry, supplier_id),
                )
                ingredient_ids.append(one(cur, "SELECT id FROM ingredients WHERE name = %s", (name,))["id"])

            # Menu item ingredients: 3–6 per item
            mii_rows = []
            for item_id in menu_item_ids:
                chosen = RNG.sample(ingredient_ids, RNG.randint(3, 6))
                for ingredient_id in chosen:
                    unit = one(cur, "SELECT unit FROM ingredients WHERE id = %s", (ingredient_id,))["unit"]
                    if unit in ("kg", "g"):
                        qty = round(RNG.uniform(0.05, 0.6), 2)
                    elif unit == "l":
                        qty = round(RNG.uniform(0.1, 0.5), 2)
                    elif unit in ("cai", "quay", "mu", "chi"):
                        qty = RNG.randint(1, 3)
                    else:
                        qty = round(RNG.uniform(0.05, 0.3), 2)
                    mii_rows.append((item_id, ingredient_id, qty))
            insert_many(
                cur,
                "INSERT INTO menu_item_ingredients (menu_item_id, ingredient_id, quantity) "
                "VALUES (%s, %s, %s) ON CONFLICT (menu_item_id, ingredient_id) DO UPDATE SET quantity = EXCLUDED.quantity",
                mii_rows,
            )

            # Stock movements: opening balances + consumption
            stock_rows = []
            movement_rows = []
            for idx, ingredient_id in enumerate(ingredient_ids, start=1):
                current = one(cur, "SELECT stock_qty FROM ingredients WHERE id = %s", (ingredient_id,))["stock_qty"]
                stock_rows.append((ingredient_id, "in", float(current), 0.0, "seed", None, "Saldo ban đầu minh hoạ.", None))
                if idx % 4 == 0:
                    qty = round(RNG.uniform(2, 40), 2)
                    movement_rows.append((ingredient_id, "out", qty, None, "seed", None, "Hao hụt/dùng mẫu minh hoạ.", None))
            insert_many(
                cur,
                "INSERT INTO stock_movements (ingredient_id, type, quantity, unit_cost, reference_type, reference_id, note, user_id) "
                "VALUES (%s, %s, %s, %s, %s, %s, %s, %s)",
                stock_rows + movement_rows,
            )
            # Keep stock_qty consistent with the movement history.
            for ingredient_id in ingredient_ids:
                total = one(
                    cur,
                    "SELECT COALESCE(SUM(CASE WHEN type = 'in' THEN quantity WHEN type = 'out' THEN -quantity ELSE 0 END), 0) AS s "
                    "FROM stock_movements WHERE ingredient_id = %s",
                    (ingredient_id,),
                )["s"]
                cur.execute("UPDATE ingredients SET stock_qty = %s WHERE id = %s", (float(total), ingredient_id))

            # Shifts for 14 days
            shift_rows = []
            for day_offset in range(-7, 7):
                shift_date = TODAY + dt.timedelta(days=day_offset)
                for staff_id in staff_ids:
                    start = "08:00:00" if day_offset % 2 == 0 else "14:00:00"
                    end = "14:00:00" if start == "08:00:00" else "22:00:00"
                    status = "worked" if shift_date <= TODAY else "scheduled"
                    shift_rows.append((staff_id, shift_date.isoformat(), start, end, "Lễ tân" if staff_id % 4 == 0 else ("Thu ngân" if staff_id % 4 == 1 else ("Bếp" if staff_id % 4 == 2 else "Quản lý")), status))
            insert_many(
                cur,
                "INSERT INTO shifts (staff_id, shift_date, start_time, end_time, role, status) "
                "VALUES (%s, %s, %s, %s, %s, %s)",
                shift_rows,
            )

            # Reservations: 200
            time_slots = [(10, 0), (11, 0), (12, 0), (13, 0), (17, 0), (18, 0), (19, 0), (20, 0)]
            reservation_ids: list[int] = []
            reservation_codes: set[str] = set()
            for n in range(1, 201):
                days_ago = RNG.randint(-30, 30)
                res_date = TODAY + dt.timedelta(days=days_ago)
                hour, minute = RNG.choice(time_slots)
                start = dt.time(hour, minute)
                duration = 120 if RNG.random() < 0.45 else 90
                end = add_minutes(start, duration)
                party_size = RNG.choice([1, 2, 2, 3, 3, 4, 4, 5, 6, 6, 8, 10, 12])
                if days_ago < 0:
                    status = RNG.choices(["completed", "cancelled", "no_show"], weights=[70, 15, 15])[0]
                elif days_ago == 0:
                    status = RNG.choices(["seated", "served", "completed", "confirmed", "pending", "cancelled", "no_show"], weights=[25, 25, 15, 20, 15, 10, 15])[0]
                else:
                    status = RNG.choices(["confirmed", "pending", "cancelled", "no_show"], weights=[55, 30, 10, 5])[0]

                customer_id = RNG.choice(customer_ids)
                staff_id = RNG.choice(staff_ids)
                zone_id = RNG.choice(zone_ids)
                # Pick 1–2 tables with enough capacity and no overlap.
                chosen_tables: list[int] = []
                attempts = 0
                while len(chosen_tables) < (2 if party_size > 8 else 1) and attempts < 30:
                    attempts += 1
                    candidates = [tid for tid in table_ids if one(cur, "SELECT capacity FROM tables WHERE id = %s", (tid,))["capacity"] >= party_size]
                    if not candidates:
                        break
                    table_id = RNG.choice(candidates)
                    if table_id in chosen_tables:
                        continue
                    overlap = one(
                        cur,
                        "SELECT 1 FROM reservation_tables rt "
                        "JOIN reservations r ON r.id = rt.reservation_id "
                        "WHERE rt.table_id = %s AND r.reservation_date = %s "
                        "AND r.status NOT IN ('cancelled','no_show') "
                        "AND r.start_time < %s AND r.end_time > %s LIMIT 1",
                        (table_id, res_date.isoformat(), end.strftime("%H:%M:%S"), start.strftime("%H:%M:%S")),
                    )
                    if overlap is None:
                        chosen_tables.append(table_id)
                if not chosen_tables:
                    continue

                deposit = 0.0
                if status in ("confirmed", "seated", "served", "completed"):
                    if party_size >= 6:
                        deposit = float(RNG.randint(200000, 500000))
                    else:
                        deposit = 0.0
                deposit_paid = deposit if deposit > 0 and status in ("confirmed", "seated", "served", "completed") else 0.0
                code = f"RB{n:06d}"
                reservation_codes.add(code)
                cur.execute(
                    "INSERT INTO reservations (code, customer_id, staff_id, reservation_type, title, party_size, "
                    "reservation_date, start_time, end_time, zone_id, special_requests, deposit_amount, deposit_paid, "
                    "status, created_by) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                    (
                        code,
                        customer_id,
                        staff_id,
                        "party" if party_size >= 6 else "table",
                        f"Bàn/tiệc Demo {n}",
                        party_size,
                        res_date.isoformat(),
                        start.strftime("%H:%M:%S"),
                        end.strftime("%H:%M:%S"),
                        zone_id,
                        RNG.choice([None, "Không đậu nếp", "Có trẻ em", "Sinh nhật", "Chỗ yên tĩnh"]),
                        deposit,
                        deposit_paid,
                        status,
                        user_ids["admin@demo.local"],
                    ),
                )
                reservation_id = one(cur, "SELECT id FROM reservations WHERE code = %s", (code,))["id"]
                reservation_ids.append(reservation_id)
                for table_id in chosen_tables:
                    cur.execute(
                        "INSERT INTO reservation_tables (reservation_id, table_id) VALUES (%s, %s)",
                        (reservation_id, table_id),
                    )

            # Orders: 100
            order_ids: list[int] = []
            for n in range(1, 101):
                days_ago = RNG.randint(-30, 30)
                order_date = TODAY + dt.timedelta(days=days_ago)
                customer_id = RNG.choice(customer_ids)
                staff_id = RNG.choice(staff_ids)
                order_type = RNG.choices(["dine_in", "takeaway", "event"], weights=[70, 25, 5])[0]
                table_id = RNG.choice(table_ids) if order_type == "dine_in" else None
                reservation_id = None
                if order_type == "dine_in" and RNG.random() < 0.35 and reservation_ids:
                    reservation_id = RNG.choice(reservation_ids)
                if days_ago < 0:
                    status = RNG.choices(["completed", "cancelled", "served", "preparing"], weights=[65, 10, 15, 10])[0]
                elif days_ago == 0:
                    status = RNG.choices(["served", "preparing", "completed", "pending", "cancelled"], weights=[30, 30, 20, 15, 5])[0]
                else:
                    status = RNG.choices(["confirmed", "pending", "preparing", "cancelled"], weights=[40, 35, 15, 10])[0]

                item_count = RNG.randint(1, 6)
                chosen_items = RNG.sample(menu_item_ids, min(item_count, len(menu_item_ids)))
                item_rows = []
                subtotal = 0.0
                for item_id in chosen_items:
                    item = one(cur, "SELECT name, price FROM menu_items WHERE id = %s", (item_id,))
                    qty = RNG.randint(1, 3)
                    unit_price = float(item["price"])
                    total = round(unit_price * qty, 2)
                    subtotal += total
                    item_rows.append((item_id, qty, unit_price, total, RNG.choice([None, "Không cay", "Ít đá", "Tăng số lượng"])))
                discount = round(subtotal * RNG.choice([0.0, 0.0, 0.05, 0.10]), 2) if subtotal else 0.0
                tax = round((subtotal - discount) * 0.08, 2)
                total = round(subtotal - discount + tax, 2)
                code = f"OD{n:06d}"
                cur.execute(
                    "INSERT INTO orders (code, customer_id, staff_id, reservation_id, order_type, table_id, status, "
                    "subtotal, discount, tax, total, notes) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                    (code, customer_id, staff_id, reservation_id, order_type, table_id, status, subtotal, discount, tax, total,
                     RNG.choice([None, "Giao tận nơi", "Dọn tại bàn", "Tiệc nhỏ", "Không cần cân"])),
                )
                order_id = one(cur, "SELECT id FROM orders WHERE code = %s", (code,))["id"]
                order_ids.append(order_id)
                insert_many(
                    cur,
                    "INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total, notes) "
                    "VALUES (%s, %s, %s, %s, %s, %s)",
                    [(order_id, item_id, qty, unit_price, total, note) for (item_id, qty, unit_price, total, note) in item_rows],
                )

                invoice_code = f"INV{n:06d}"
                invoice_status = "paid" if status in ("completed", "served") else ("cancelled" if status == "cancelled" else "open")
                method = RNG.choice(["cash", "transfer", "qr", "sepay"]) if invoice_status == "paid" else RNG.choice(["sepay", "transfer", None])
                cur.execute(
                    "INSERT INTO invoices (invoice_code, order_id, reservation_id, customer_id, subtotal, discount, tax, total, "
                    "status, payment_method, notes) VALUES (%s, %s, NULL, %s, %s, %s, %s, %s, %s, %s, %s)",
                    (invoice_code, order_id, customer_id, subtotal, discount, tax, total, invoice_status, method,
                     RNG.choice([None, "Đơn mang về", "Đơn tại bàn"])),
                )
                invoice_id = one(cur, "SELECT id FROM invoices WHERE invoice_code = %s", (invoice_code,))["id"]

                if invoice_status == "paid":
                    provider = RNG.choice(["cash", "transfer", "sepay", "manual"])
                    reference = f"{provider.upper()}{n:08d}"
                    paid_at = dt.datetime.combine(order_date, dt.time(20, 0)) + dt.timedelta(minutes=RNG.randint(0, 180))
                    payload = None
                    if provider == "sepay":
                        payload = Jsonb(json.dumps({
                            "transaction": f"SEP{n:08d}",
                            "amount": total,
                            "status": "completed",
                            "note": f"Demo order {code}",
                        }, ensure_ascii=False))
                    cur.execute(
                        "INSERT INTO payments (invoice_id, reservation_id, provider, provider_reference, amount, method, status, paid_at, webhook_payload) "
                        "VALUES (%s, NULL, %s, %s, %s, %s, 'paid', %s, %s)",
                        (invoice_id, provider, reference, total, method, paid_at, payload),
                    )
                elif invoice_status == "open":
                    provider = RNG.choice(["sepay", "transfer", "cash"])
                    reference = f"PEND{n:08d}"
                    cur.execute(
                        "INSERT INTO payments (invoice_id, reservation_id, provider, provider_reference, amount, method, status) "
                        "VALUES (%s, NULL, %s, %s, %s, %s, 'pending')",
                        (invoice_id, provider, reference, total, method),
                    )
                else:
                    cur.execute(
                        "INSERT INTO payments (invoice_id, reservation_id, provider, provider_reference, amount, method, status) "
                        "VALUES (%s, NULL, 'manual', %s, %s, 'cash', 'cancelled')",
                        (invoice_id, f"CXL{n:08d}", total),
                    )

            # Deposit invoices for reservations
            deposit_count = 0
            for reservation_id in reservation_ids:
                res = one(cur, "SELECT customer_id, deposit_amount, deposit_paid, status FROM reservations WHERE id = %s", (reservation_id,))
                if not res or float(res["deposit_amount"] or 0) <= 0:
                    continue
                deposit_count += 1
                invoice_code = f"INVDEP{deposit_count:06d}"
                status = "paid" if float(res["deposit_paid"] or 0) > 0 and res["status"] not in ("cancelled", "no_show") else "open"
                cur.execute(
                    "INSERT INTO invoices (invoice_code, order_id, reservation_id, customer_id, subtotal, discount, tax, total, "
                    "status, payment_method, notes) VALUES (%s, NULL, %s, %s, %s, 0, 0, %s, %s, 'sepay', 'Đặt cọc đặt bàn/tiệc')",
                    (invoice_code, reservation_id, res["customer_id"], float(res["deposit_amount"]), float(res["deposit_amount"]), status),
                )
                invoice_id = one(cur, "SELECT id FROM invoices WHERE invoice_code = %s", (invoice_code,))["id"]
                if status == "paid":
                    provider = RNG.choice(["sepay", "cash"])
                    reference = f"DEP{deposit_count:08d}"
                    cur.execute(
                        "INSERT INTO payments (invoice_id, reservation_id, provider, provider_reference, amount, method, status, paid_at) "
                        "VALUES (%s, %s, %s, %s, %s, %s, 'paid', CURRENT_TIMESTAMP)",
                        (invoice_id, reservation_id, provider, reference, float(res["deposit_amount"]), provider),
                    )
                else:
                    cur.execute(
                        "INSERT INTO payments (invoice_id, reservation_id, provider, provider_reference, amount, method, status) "
                        "VALUES (%s, %s, 'sepay', %s, %s, 'sepay', 'pending')",
                        (invoice_id, reservation_id, f"DEPPEND{deposit_count:08d}", float(res["deposit_amount"])),
                    )

            # AI conversations/messages: 300 messages
            ai_conv_count = 150
            for c in range(1, ai_conv_count + 1):
                user_id = RNG.choice(customer_user_ids)
                title = RNG.choice(["Tư vấn thực đơn", "Gợi ý bữa tối", "Combo tiệc", "Đồ uống kèm món"])
                cur.execute(
                    "INSERT INTO ai_conversations (user_id, title) VALUES (%s, %s)",
                    (user_id, title),
                )
                conversation_id = one(cur, "SELECT id FROM ai_conversations ORDER BY id DESC LIMIT 1")["id"]
                prompt = RNG.choice(PROMPT_TEMPLATES).format(
                    party=RNG.choice([2, 3, 4, 6, 8, 12]),
                    budget=RNG.randint(40000, 200000),
                    dish=RNG.choice(MAIN_NAMES[:20]),
                )
                menu_pick = one(cur, "SELECT name, price FROM menu_items WHERE is_active = 1 ORDER BY random() LIMIT 1")
                assistant = (
                    f"Với {RNG.choice([2, 3, 4, 6, 8, 12])} khách, món {menu_pick['name']} (giá {int(menu_pick['price']):,} VND) "
                    f"là lựa chọn phù hợp. Bạn có thể thêm món khai vị và đồ uống để hoàn thành thực đơn."
                )
                cur.execute(
                    "INSERT INTO ai_messages (conversation_id, role, content, prompt_tokens, response_tokens, latency_ms, model, fallback_used) "
                    "VALUES (%s, 'user', %s, %s, NULL, %s, %s, 0)",
                    (conversation_id, prompt, RNG.randint(40, 400), RNG.randint(200, 2500), "gemini-3.5-flash-lite"),
                )
                cur.execute(
                    "INSERT INTO ai_messages (conversation_id, role, content, prompt_tokens, response_tokens, latency_ms, model, fallback_used) "
                    "VALUES (%s, 'assistant', %s, NULL, %s, %s, %s, %s)",
                    (conversation_id, assistant, RNG.randint(100, 1200), RNG.randint(300, 3000), "gemini-3.5-flash-lite", 1 if RNG.random() < 0.05 else 0),
                )

            # Homepage content
            homepage_rows = [
                ("hero", "Nhà hàng Demo – thực đơn & đặt bàn online", "Khám phá thực đơn, đặt bàn/tiệc và nhận tư vấn AI.", None, 1, 0),
                ("booking", "Đặt bàn/tiệc nhanh", "Chọn ngày, giờ, số khách và khu vực phù hợp.", None, 1, 1),
                ("ai", "AI tư vấn thực đơn", "Gợi ý món, combo và thực đơn theo ngân sách, số khách.", None, 1, 2),
                ("payment", "Thanh toán online qua SePay", "QR VietQR/link thanh toán và đối soát tự động qua webhook.", None, 1, 3),
            ]
            insert_many(
                cur,
                "INSERT INTO homepage_contents (key, title, content, image_path, is_active, sort_order) "
                "VALUES (%s, %s, %s, %s, %s, %s) ON CONFLICT (key) DO UPDATE SET title = EXCLUDED.title, content = EXCLUDED.content",
                homepage_rows,
            )

            # Audit logs: 100 sample actions
            audit_actions = [
                ("reservation.create", "reservations", RNG.randint(1, 200)),
                ("reservation.update", "reservations", RNG.randint(1, 200)),
                ("order.update", "orders", RNG.randint(1, 100)),
                ("menu.update", "menu_items", RNG.randint(1, 100)),
                ("stock.adjust", "ingredients", RNG.randint(1, 150)),
                ("payment.verify", "payments", RNG.randint(1, 200)),
            ]
            audit_rows = []
            for _ in range(100):
                action, entity_type, entity_id = RNG.choice(audit_actions)
                audit_rows.append((
                    RNG.choice(list(user_ids.values()) + staff_user_ids),
                    action,
                    entity_type,
                    entity_id,
                    Jsonb(json.dumps({"before": {"status": "demo"}})),
                    Jsonb(json.dumps({"after": {"status": "demo"}})),
                    "127.0.0.1",
                    "Demo user agent",
                ))
            insert_many(
                cur,
                "INSERT INTO audit_logs (user_id, action, entity_type, entity_id, old_value, new_value, ip, user_agent) "
                "VALUES (%s, %s, %s, %s, %s, %s, %s, %s)",
                audit_rows,
            )

            # Notifications: 100 sample messages
            notif_rows = []
            for _ in range(100):
                kind = RNG.random() < 0.6
                if kind and reservation_ids:
                    reservation_id = RNG.choice(reservation_ids)
                    order_id = None
                    user_id = one(
                        cur,
                        "SELECT u.id AS user_id FROM reservations r JOIN customers c ON c.id = r.customer_id JOIN users u ON u.id = c.user_id WHERE r.id = %s",
                        (reservation_id,),
                    )["user_id"]
                    subject = "Xác nhận đặt bàn/tiệc"
                    body = "Hệ thống đã ghi nhận yêu cầu đặt bàn/tiệc của bạn."
                else:
                    reservation_id = None
                    order_id = RNG.choice(order_ids) if order_ids else None
                    user_id = one(
                        cur,
                        "SELECT u.id AS user_id FROM orders o JOIN customers c ON c.id = o.customer_id JOIN users u ON u.id = c.user_id WHERE o.id = %s",
                        (order_id,),
                    )["user_id"] if order_id else customer_user_ids[0]
                    subject = "Cập nhật đơn hàng"
                    body = "Đơn hàng của bạn đã được cập nhật trạng thái."
                notif_rows.append((
                    user_id,
                    reservation_id,
                    order_id,
                    RNG.choice(["in_app", "email", "sms"]),
                    "demo@example.test",
                    subject,
                    body,
                    "sent",
                    dt.datetime.now() - dt.timedelta(minutes=RNG.randint(1, 10000)),
                    None,
                ))
            insert_many(
                cur,
                "INSERT INTO notifications (user_id, reservation_id, order_id, channel, recipient, subject, body, status, sent_at, error) "
                "VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                notif_rows,
            )

            # Summary
            tables_list = [
                "roles", "permissions", "role_permissions", "users", "customers", "staff", "shifts",
                "zones", "tables", "menu_categories", "menu_items", "suppliers", "ingredients",
                "menu_item_ingredients", "stock_movements", "reservations", "reservation_tables",
                "orders", "order_items", "invoices", "payments", "sepay_webhook_logs",
                "ai_conversations", "ai_messages", "homepage_contents", "audit_logs", "notifications",
            ]
            print("Seed complete.")
            for table in tables_list:
                count = one(cur, f"SELECT COUNT(*) AS c FROM {table}")["c"]
                print(f"  {table}: {count}")
            print(f"  customers: {len(customer_ids)}, staff: {len(staff_ids)}, reservations: {len(reservation_ids)}, orders: {len(order_ids)}")
    finally:
        conn.close()
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
