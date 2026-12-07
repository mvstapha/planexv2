<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CabinetSeeder::class,
            TypeUserSeeder::class,
            UserSeeder::class,
            ClientSeeder::class,
            AgentAiSeeder::class,
            RdvSeeder::class,
        ]);
    }
}