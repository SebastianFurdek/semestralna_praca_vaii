<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'user';
    protected static array $columnsMap = [
        'first_name' => 'firstName',
        'last_name' => 'lastName',
        'password' => 'passwordHash',
        'created_at' => 'createdAt',
    ];
    protected static ?array $fillable = ['firstName', 'lastName', 'username', 'email', 'passwordHash'];

    public ?int $id = null;
    public string $firstName = '';
    public string $lastName = '';
    public string $username = '';
    public string $email = '';
    public string $passwordHash = '';
    public string $role = 'user';
    public ?string $createdAt = null;
}
