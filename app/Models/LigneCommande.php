<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LigneCommande extends Model
{
    protected $table = 'lignes_commande';

    protected $fillable = [
        'commande_id',
        'article_id',
        'quantite',
    ];

    protected $casts = [
        'quantite' => 'integer',
    ];

    public function commande(): BelongsTo
    {
        return $this->belongsTo(
            CommandeFournisseur::class,
            'commande_id'
        );
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
