<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Az első admin – az adatok a .env fájlból jönnek (ADMIN_EMAIL, ADMIN_PASSWORD)
        User::updateOrCreate(
            ['email' => strtolower(env('ADMIN_EMAIL', 'admin@pedalpont.hu'))],
            [
                'name' => env('ADMIN_NAME', 'Admin'),
                'password' => env('ADMIN_PASSWORD', 'admin12345'),
                'role' => 'admin',
            ]
        );
    }
}
