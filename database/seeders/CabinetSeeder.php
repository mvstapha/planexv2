<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cabinet;

class CabinetSeeder extends Seeder
{
    public function run(): void
    {
        Cabinet::insert([
            [
                'nom' => 'Cabinet Medical Agadir',
                'adresse' => 'Agadir, Maroc',
                'telephone' => '0528000000',
                'specialite' => 'Medecine generale',
            ],
            [
                'nom' => 'Cabinet Dentaire Casablanca',
                'adresse' => 'Casablanca, Maroc',
                'telephone' => '0522000000',
                'specialite' => 'Dentiste',
            ],
        ]);
    }
}