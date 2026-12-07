<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';

    protected $fillable = [
        'nom',
        'email',
        'telephone',
    ];

    public function commandes(): HasMany
    {
        return $this->hasMany(
            CommandeFournisseur::class,
            'fournisseur_id'
        );
    }
}
