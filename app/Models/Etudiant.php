<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = ['nom', 'email', 'date_naissance', 'filiere_id'];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
}
