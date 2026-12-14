<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'reference',
        'nom',
        'categorie',
        'unite',
        'quantite',
        'seuil_alerte',
        'prix_unitaire_ht',
        'emplacement',
        'site_id',
    ];

    protected function casts(): array
    {
        return [
            'quantite' => 'integer',
            'seuil_alerte' => 'integer',
            'prix_unitaire_ht' => 'decimal:2',
        ];
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class)->latest();
    }

    public function estEnAlerte(): bool
    {
        return $this->quantite <= $this->seuil_alerte;
    }

    public function getValeurStockAttribute(): float
    {
        return round($this->quantite * (float) $this->prix_unitaire_ht, 2);
    }
}
