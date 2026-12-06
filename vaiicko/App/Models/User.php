<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'user';
    protected static array $columnsMap = [
        'password_hash' => 'passwordHash',
        'created_at' => 'createdAt',
    ];
    protected static ?array $fillable = ['username', 'email', 'passwordHash', 'role'];

    public ?int $id = null;
    public string $username = '';
    public string $email = '';
    public string $passwordHash = '';
    public string $role = 'user';
    public ?string $createdAt = null;
}
