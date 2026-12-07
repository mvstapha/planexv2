<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'cabinet_id',
        'nom',
        'telephone',
        'date_naissance',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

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