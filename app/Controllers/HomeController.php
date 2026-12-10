<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\ReportService;

final class HomeController extends Controller
{
    public function index(): void
    {
        $featured = Database::fetchAll(
            'SELECT m.*, c.name AS category_name
             FROM menu_items m
             LEFT JOIN menu_categories c ON c.id = m.category_id
             WHERE m.is_active = 1
             ORDER BY m.price DESC
             LIMIT 8',
        );
        $categories = Database::fetchAll(
                    'SELECT * FROM menu_categories WHERE is_active = 1 ORDER BY sort_order, name'
                );
                $comboFeatured = Database::fetchAll(
                    'SELECT * FROM combos WHERE is_active = 1 ORDER BY sort_order, id LIMIT 3'
                );
                $homepage = Database::fetchAll(
                    'SELECT * FROM homepage_contents WHERE is_active = 1 ORDER BY sort_order, id',
                );

                $this->view('home/index', [
                    'featured' => $featured,
                    'categories' => $categories,
                    'comboFeatured' => $comboFeatured,
                    'homepage' => $homepage,
                    'stats' => ReportService::summary(),
                ]);
    }
}
