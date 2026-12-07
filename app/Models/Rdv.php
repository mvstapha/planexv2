<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rdv extends Model
{
    protected $table = 'rdv';

    protected $fillable = [
        'cabinet_id',
        'client_id',
        'agent_ai_id',
        'user_id',
        'date',
        'heure_debut',
        'heure_fin',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    // Relations

    public function cabinet()
    {
        return $this->belongsTo(Cabinet::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function agentAi()
    {
        return $this->belongsTo(AgentAi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}