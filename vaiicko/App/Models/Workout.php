<?php

namespace App\Models;

use Framework\Core\Model;

class Workout extends Model
{
    protected static ?string $tableName = 'workout';
    protected static array $columnsMap = [
        'user_id' => 'userId',
    ];
    protected static ?array $fillable = ['name', 'description'];

    public ?int $id = null;
    public int $userId = 0;
    public string $name = '';
    public ?string $description = null;
}
