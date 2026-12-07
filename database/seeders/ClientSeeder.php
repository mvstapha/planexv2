<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::insert([
            [
                'cabinet_id' => 1,
                'nom' => 'Ahmed Alami',
                'telephone' => '0611111111',
                'date_naissance' => '1995-05-10',
            ],
            [
                'cabinet_id' => 1,
                'nom' => 'Sara Amrani',
                'telephone' => '0622222222',
                'date_naissance' => '2000-08-15',
            ],
            [
                'cabinet_id' => 2,
                'nom' => 'Youssef Karim',
                'telephone' => '0633333333',
                'date_naissance' => '1988-12-20',
            ],
            [
                'cabinet_id' => 2,
                'nom' => 'Meryem Bennis',
                'telephone' => '0644444444',
                'date_naissance' => '1998-03-12',
            ],
        ]);
    }
}