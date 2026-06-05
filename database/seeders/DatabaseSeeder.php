<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Creazione dell'utente Admin predefinito
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password') // Assicura che la password sia cifrata correttamente
        ]);

        // TASK 3b — Aggiungi il ProjectSeeder all'elenco dei Seeder eseguiti
        $this->call([
            EmployeeSeeder::class,
            DepartmentSeeder::class,
            ProjectSeeder::class, // Aggiunto per il TASK 3b
        ]);
    }
}