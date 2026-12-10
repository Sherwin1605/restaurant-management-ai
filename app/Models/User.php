<?php

declare(strict_types=1);

namespace App\Models;

final class User extends BaseModel
{
    protected static string $table = 'users';
    protected static array $fillable = ['email', 'phone', 'password_hash', 'full_name', 'role_id', 'is_active'];
}
