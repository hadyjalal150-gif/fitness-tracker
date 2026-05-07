<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workout extends Model
{
    protected $fillable = [
        'user_id',
        'workout_date',
        'exercise_type',
        'duration',
        'calories_burned',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
