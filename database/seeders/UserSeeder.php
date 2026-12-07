<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'cabinet_id' => 1,
            'nom' => 'Admin Agadir',
            'email' => 'admin.agadir@gmail.com',
            'password' => 'password123',
            'type_user_id' => 1,
        ]);

        User::create([
            'cabinet_id' => 1,
            'nom' => 'Assistante Agadir',
            'email' => 'assistante.agadir@gmail.com',
            'password' => 'password123',
            'type_user_id' => 2,
        ]);

        User::create([
            'cabinet_id' => 2,
            'nom' => 'Admin Casablanca',
            'email' => 'admin.casa@gmail.com',
            'password' => 'password123',
            'type_user_id' => 1,
        ]);

        User::create([
            'cabinet_id' => 2,
            'nom' => 'Assistante Casablanca',
            'email' => 'assistante.casa@gmail.com',
            'password' => 'password123',
            'type_user_id' => 2,
        ]);
    }
}