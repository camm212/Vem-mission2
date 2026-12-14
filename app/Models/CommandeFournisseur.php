<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandeFournisseur extends Model
{
    protected $table = 'commandes_fournisseurs';

    protected $fillable = [
        'numero',
        'fournisseur_id',
        'site_id',
        'user_id',
        'valideur_id',
        'statut',
        'date_commande',
        'date_reception',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_commande' => 'date',
            'date_reception' => 'date',
        ];
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function valideur()
    {
        return $this->belongsTo(User::class, 'valideur_id');
    }

    public function lignes()
    {
        return $this->hasMany(LigneCommande::class, 'commande_id');
    }

    public function getTotalHtAttribute(): float
    {
        return (float) $this->lignes->sum(function ($ligne) {
            $prix = (float) ($ligne->article->prix_unitaire_ht ?? 0);
            return $ligne->quantite * $prix;
        });
    }
}
