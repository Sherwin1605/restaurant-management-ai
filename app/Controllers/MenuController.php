<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;

final class MenuController extends Controller
{
    public function index(): void
    {
        $q = trim((string) ($this->request()->input('q', '') ?? ''));
        $categoryId = (int) ($this->request()->input('category', 0) ?? 0);
        $maxPrice = (float) ($this->request()->input('max_price', 0) ?? 0);
        $sort = (string) ($this->request()->input('sort', 'featured') ?? 'featured');

        $sql = 'SELECT m.*, c.name AS category_name
                FROM menu_items m
                LEFT JOIN menu_categories c ON c.id = m.category_id
                WHERE m.is_active = 1';
        $params = [];

        if ($q !== '') {
            $sql .= ' AND (m.name LIKE %s OR m.description LIKE %s)';
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
        }
        if ($categoryId > 0) {
            $sql .= ' AND m.category_id = %s';
            $params[] = $categoryId;
        }
        if ($maxPrice > 0) {
            $sql .= ' AND m.price <= %s';
            $params[] = $maxPrice;
        }

        $orderSql = match ($sort) {
            'price_asc' => 'ORDER BY m.price ASC, m.name ASC',
            'price_desc' => 'ORDER BY m.price DESC, m.name ASC',
            'name' => 'ORDER BY m.name ASC',
            default => 'ORDER BY m.id DESC',
        };
        $sql .= ' ' . $orderSql;

        $items = Database::fetchAll($sql, $params);
        $categories = Database::fetchAll('SELECT * FROM menu_categories WHERE is_active = 1 ORDER BY sort_order, name');
        $priceRanges = Database::fetchAll('SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM menu_items WHERE is_active = 1');

        $this->view('menu/index', [
            'items' => $items,
            'categories' => $categories,
            'filters' => ['q' => $q, 'category' => $categoryId, 'max_price' => $maxPrice, 'sort' => $sort],
            'priceRange' => $priceRanges[0] ?? ['min_price' => 0, 'max_price' => 0],
        ]);
    }

    public function show(string $id): void
    {
        $item = Database::fetchOne(
            'SELECT m.*, c.name AS category_name
             FROM menu_items m
             LEFT JOIN menu_categories c ON c.id = m.category_id
             WHERE m.id = %s AND m.is_active = 1',
            [(int) $id],
        );
        if ($item === null) {
            Response::abort(404, 'Món không tồn tại hoặc đã ngừng bán.');
        }

        $ingredients = Database::fetchAll(
            'SELECT i.name, i.unit, mii.quantity
             FROM menu_item_ingredients mii
             JOIN ingredients i ON i.id = mii.ingredient_id
             WHERE mii.menu_item_id = %s
             ORDER BY i.name',
            [(int) $item['id']],
        );
        $related = Database::fetchAll(
            'SELECT m.id, m.name, m.price, m.image_path
             FROM menu_items m
             WHERE m.is_active = 1 AND m.id <> %s AND m.category_id = %s
             ORDER BY m.id
             LIMIT 4',
            [(int) $item['id'], (int) $item['category_id']],
        );

        $this->view('menu/show', ['item' => $item, 'ingredients' => $ingredients, 'related' => $related]);
    }
}
