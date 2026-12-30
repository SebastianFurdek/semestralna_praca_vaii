<?php

namespace App\Models;

use Framework\Core\Model;

class WorkoutExercise extends Model
{
    protected static ?string $tableName = 'workout_exercise';
    protected static array $columnsMap = [
        'workout_id' => 'workoutId',
        'exercise_id' => 'exerciseId',
        'repetition' => 'repetitions',
    ];
    protected static ?array $fillable = ['workoutId', 'exerciseId', 'series', 'repetitions', 'weight'];

    public ?int $id = null;
    public int $workoutId = 0;
    public int $exerciseId = 0;
    public int $series = 0;
    public int $repetitions = 0;
    public float $weight = 0.0;
    public string $exercise_name = '';
    public string $workout_name = '';
}
