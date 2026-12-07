<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AgentAi;

class AgentAiSeeder extends Seeder
{
    public function run(): void
    {
        AgentAi::insert([
            [
                'cabinet_id' => 1,
                'nom' => 'Assistant AI Agadir',
                'voix' => 'female',
                'langue' => 'fr',
                'ton' => 'professionnel',
                'statut' => 'active',
            ],
            [
                'cabinet_id' => 2,
                'nom' => 'Assistant AI Casablanca',
                'voix' => 'male',
                'langue' => 'ar',
                'ton' => 'amical',
                'statut' => 'active',
            ],
        ]);
    }
}