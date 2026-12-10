<?php

declare(strict_types=1);

namespace App\Models;

final class MenuItem extends BaseModel
{
    protected static string $table = 'menu_items';
    protected static array $fillable = ['category_id', 'name', 'description', 'price', 'image_path', 'prep_time', 'is_active'];
}
