<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rdv;

class RdvSeeder extends Seeder
{
    public function run(): void
    {
        Rdv::insert([
            [
                'cabinet_id' => 1,
                'client_id' => 1,
                'agent_ai_id' => 1,
                'user_id' => 2,
                'date' => '2026-12-10',
                'heure_debut' => '09:00:00',
                'heure_fin' => '09:30:00',
                'statut' => 'confirme',
            ],
            [
                'cabinet_id' => 1,
                'client_id' => 2,
                'agent_ai_id' => 1,
                'user_id' => 1,
                'date' => '2026-12-11',
                'heure_debut' => '10:00:00',
                'heure_fin' => '10:30:00',
                'statut' => 'en_attente',
            ],
            [
                'cabinet_id' => 2,
                'client_id' => 3,
                'agent_ai_id' => 2,
                'user_id' => 4,
                'date' => '2026-12-12',
                'heure_debut' => '11:00:00',
                'heure_fin' => '11:30:00',
                'statut' => 'confirme',
            ],
            [
                'cabinet_id' => 2,
                'client_id' => 4,
                'agent_ai_id' => 2,
                'user_id' => 3,
                'date' => '2026-12-13',
                'heure_debut' => '14:00:00',
                'heure_fin' => '14:30:00',
                'statut' => 'termine',
            ],
        ]);
    }
}