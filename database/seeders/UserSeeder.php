<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Contributeur',
            'email' => 'contributeur@otakulist.fr',
            'password' => Hash::make('password'),
            'role' => 'contributeur',
        ]);

        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@otakulist.fr',
            'password' => Hash::make('password'),
            'role' => 'administrateur',
        ]);
    }
}
