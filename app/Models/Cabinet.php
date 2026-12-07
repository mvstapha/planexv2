<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabinet extends Model
{
    protected $table = 'cabinet';

    protected $fillable = [
        'nom',
        'adresse',
        'telephone',
        'specialite',
    ];

    // Relations

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function agentsAi()
    {
        return $this->hasMany(AgentAi::class);
    }

    public function rdvs()
    {
        return $this->hasMany(Rdv::class);
    }
}