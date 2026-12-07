<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RapportEnvironnemental extends Model
{
    protected $table = 'rapports_environnementaux';

    protected $fillable = [
        'titre',
        'type',
        'annee',
        'periode',
        'fichier',
    ];

    protected $casts = [
        'annee' => 'integer',
    ];
}
