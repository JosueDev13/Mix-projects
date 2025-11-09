<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Task::create(['title' => 'Comprar frutas']);
        Task::create(['title' => 'Hacer ejercicio']);
        Task::create(['title' => 'Leer manga']);
        Task::create(['title' => 'Patatas con ketchup']);
    }
}
