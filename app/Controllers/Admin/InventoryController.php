<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\CSRF;
use App\Core\Database;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

final class InventoryController extends Controller
{
    public function request(): Request
    {
        return new Request();
    }

    public function index(): void
    {
        $this->requirePermission('inventory.manage');
        $lowOnly = (int) ($this->request()->input('low', 0) ?? 0) === 1;
        $sql = 'SELECT i.*, s.name AS supplier_name,
                       (i.stock_qty <= i.min_stock) AS is_low,
                       (i.expiry_date IS NOT NULL AND i.expiry_date <= CURDATE() + INTERVAL 3 DAY) AS expiring_soon
                FROM ingredients i
                LEFT JOIN suppliers s ON s.id = i.supplier_id
                WHERE 1 = 1';
        $params = [];
        if ($lowOnly) {
            $sql .= ' AND i.stock_qty <= i.min_stock';
        }
        $sql .= ' ORDER BY is_low DESC, i.stock_qty ASC, i.name ASC';

        $this->view('admin/inventory/index', [
            'ingredients' => Database::fetchAll($sql, $params),
            'lowOnly' => $lowOnly,
            'suppliers' => Database::fetchAll('SELECT * FROM suppliers WHERE is_active = 1 ORDER BY name'),
        ]);
    }

    public function movements(): void
    {
        $this->requirePermission('inventory.manage');
        $movements = Database::fetchAll(
            'SELECT sm.*, i.name AS ingredient_name, i.unit, u.full_name AS user_name
             FROM stock_movements sm
             JOIN ingredients i ON i.id = sm.ingredient_id
             LEFT JOIN users u ON u.id = sm.user_id
             ORDER BY sm.id DESC
             LIMIT 500',
        );
        $this->view('admin/inventory/movements', [
            'movements' => $movements,
            'ingredients' => Database::fetchAll('SELECT id, name, unit, stock_qty FROM ingredients ORDER BY name'),
            'suppliers' => Database::fetchAll('SELECT id, name FROM suppliers ORDER BY name'),
        ]);
    }

    public function storeMovement(): void
    {
        $this->requirePermission('inventory.manage');
        CSRF::verify();
        $data = $_POST;
        $validator = new Validator($data, ['ingredient_id' => 'Nguyên liệu', 'type' => 'Loại nhập/xuất', 'quantity' => 'Số lượng']);
        $validator->required('ingredient_id')->numeric('ingredient_id')
            ->required('quantity')->numeric('quantity')
            ->in('type', ['in', 'out', 'adjust']);
        if (!$validator->passes()) {
            Flash::keepOld($data);
            $this->errors($validator->errors());
            Response::redirect('/admin/inventory/movements');
        }

        $ingredientId = (int) $data['ingredient_id'];
        $ingredient = Database::fetchOne('SELECT * FROM ingredients WHERE id = %s', [$ingredientId]);
        if ($ingredient === null) {
            Flash::set('error', 'Nguyên liệu không tồn tại.');
            Response::redirect('/admin/inventory/movements');
        }
        $quantity = (float) $data['quantity'];
        if ($quantity <= 0) {
            Flash::set('error', 'Số lượng phải lớn hơn 0.');
            Response::redirect('/admin/inventory/movements');
        }

        $type = (string) $data['type'];
        Database::execute(
            'INSERT INTO stock_movements (ingredient_id, type, quantity, unit_cost, reference_type, reference_id, note, user_id)
             VALUES (%s, %s, %s, NULL, %s, %s, %s, %s)',
            [$ingredientId, $type, $quantity, 'manual', null, $data['note'] ?? 'Cập nhật tồn kho thủ công', $this->user()['id'] ?? null],
        );

        $newStock = (float) $ingredient['stock_qty'];
        if ($type === 'in') {
            $newStock += $quantity;
        } elseif ($type === 'out') {
            $newStock = max(0, $newStock - $quantity);
        } else {
            $newStock += $quantity;
        }
        Database::execute('UPDATE ingredients SET stock_qty = %s WHERE id = %s', [$newStock, $ingredientId]);
        $this->audit('stock.movement', 'ingredients', $ingredientId, ['stock_qty' => $ingredient['stock_qty']], ['stock_qty' => $newStock]);
        Flash::set('success', 'Đã ghi nhận biến động tồn kho.');
        Response::redirect('/admin/inventory/movements');
    }
}
