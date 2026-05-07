<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::first();
        if (!$user) return;

        $workouts = [
            [
                'workout_date' => now()->subDays(3)->format('Y-m-d'),
                'exercise_type' => 'Morning Run',
                'duration' => 30,
                'calories_burned' => 350,
                'notes' => 'Feeling great!',
            ],
            [
                'workout_date' => now()->subDays(2)->format('Y-m-d'),
                'exercise_type' => 'Weight Lifting',
                'duration' => 45,
                'calories_burned' => 400,
                'notes' => 'Focused on legs.',
            ],
            [
                'workout_date' => now()->subDays(1)->format('Y-m-d'),
                'exercise_type' => 'Cycling',
                'duration' => 60,
                'calories_burned' => 600,
                'notes' => 'Long ride through the park.',
            ],
        ];

        foreach ($workouts as $workout) {
            $user->workouts()->create($workout);
        }
    }
}
