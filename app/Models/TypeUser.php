<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeUser extends Model
{
    protected $table = 'type_user';

    protected $fillable = [
        'nom',
    ];

    // Relations

    public function users()
    {
        return $this->hasMany(User::class);
    }
}