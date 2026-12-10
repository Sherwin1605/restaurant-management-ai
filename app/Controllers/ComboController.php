<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

final class ComboController extends Controller
{
    public function index(): void
    {
        $combos = Database::fetchAll(
            'SELECT * FROM combos WHERE is_active = 1 ORDER BY sort_order, id'
        );
        $items = Database::fetchAll(
            'SELECT ci.*,
                    COALESCE(m.name, ci.item_name) AS resolved_name,
                    m.id AS menu_item_id,
                    m.price AS menu_item_price,
                    m.is_active AS menu_is_active
             FROM combo_items ci
             LEFT JOIN menu_items m ON m.id = ci.menu_item_id
             ORDER BY ci.combo_id, ci.sort_order, ci.id'
        );

        $itemsByCombo = [];
        foreach ($items as $item) {
            $itemsByCombo[(int) ($item['combo_id'] ?? 0)][] = $item;
        }

        $this->view('combos/index', [
            'combos' => $combos,
            'itemsByCombo' => $itemsByCombo,
        ]);
    }
}
