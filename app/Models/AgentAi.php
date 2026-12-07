<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentAi extends Model
{
    protected $table = 'agent_ai';

    protected $fillable = [
        'cabinet_id',
        'nom',
        'voix',
        'langue',
        'ton',
        'statut',
    ];

    // Relations

    public function cabinet()
    {
        return $this->belongsTo(Cabinet::class);
    }

    public function rdvs()
    {
        return $this->hasMany(Rdv::class);
    }
}