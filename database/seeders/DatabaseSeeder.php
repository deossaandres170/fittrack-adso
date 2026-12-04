<?php

namespace Database\Seeders;

use App\Models\Routine;
use App\Models\User;
use App\Models\WorkoutLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@fittrack.test'],
            [
                'name' => 'Admin ADSO',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $atleta = User::firstOrCreate(
            ['email' => 'atleta@fittrack.test'],
            [
                'name' => 'Andrés Atleta',
                'password' => Hash::make('password123'),
                'role' => 'atleta',
            ]
        );

        $torso = Routine::firstOrCreate(
            ['user_id' => $atleta->id, 'name' => 'Torso A'],
            [
                'focus' => 'Fuerza e hipertrofia',
                'notes' => 'Descanso de 2 a 3 minutos en básicos.',
            ]
        );

        $pierna = Routine::firstOrCreate(
            ['user_id' => $atleta->id, 'name' => 'Pierna y Core'],
            [
                'focus' => 'Tren inferior',
                'notes' => 'Controlar fase excéntrica.',
            ]
        );

        if ($torso->workoutLogs()->count() === 0) {
            WorkoutLog::create([
                'routine_id' => $torso->id,
                'exercise_name' => 'Press Banca',
                'sets' => 4,
                'reps' => 8,
                'weight_kg' => 60.00,
                'performed_at' => now()->subDays(7)->toDateString(),
                'notes' => 'Buena técnica',
            ]);

            WorkoutLog::create([
                'routine_id' => $torso->id,
                'exercise_name' => 'Press Banca',
                'sets' => 4,
                'reps' => 8,
                'weight_kg' => 65.00,
                'performed_at' => now()->toDateString(),
                'notes' => 'Subimos 5 kg manteniendo repeticiones',
            ]);

            WorkoutLog::create([
                'routine_id' => $torso->id,
                'exercise_name' => 'Remo con Barra',
                'sets' => 3,
                'reps' => 10,
                'weight_kg' => 50.00,
                'performed_at' => now()->toDateString(),
                'notes' => 'Espalda neutra',
            ]);
        }

        if ($pierna->workoutLogs()->count() === 0) {
            WorkoutLog::create([
                'routine_id' => $pierna->id,
                'exercise_name' => 'Sentadilla Libre',
                'sets' => 4,
                'reps' => 6,
                'weight_kg' => 80.00,
                'performed_at' => now()->subDays(3)->toDateString(),
                'notes' => 'Profundidad completa',
            ]);
        }

        Routine::firstOrCreate(
            ['user_id' => $admin->id, 'name' => 'Rutina Base Admin'],
            [
                'focus' => 'Acondicionamiento general',
                'notes' => 'Rutina de prueba del administrador.',
            ]
        );
    }
}
