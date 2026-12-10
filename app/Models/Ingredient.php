<?php

declare(strict_types=1);

namespace App\Models;

final class Ingredient extends BaseModel
{
    protected static string $table = 'ingredients';
    protected static array $fillable = ['name', 'unit', 'stock_qty', 'min_stock', 'expiry_date', 'supplier_id'];
}
