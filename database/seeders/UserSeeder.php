<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'utilisateur admin existant
        User::create([
            'name' => 'AMOUSSOU Gregoire',
            'email' => 'greg@gmail.com',
            'password' => Hash::make('password'),
            'telephone' => '+33612345678',
        ]);

        // Créer 30 utilisateurs fake supplémentaires
        User::factory()->count(30)->create();
    }
}
