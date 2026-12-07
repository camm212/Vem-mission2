<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BonTransport extends Model
{
    protected $table = 'bons_transport';

    protected $fillable = [
        'mouvement_id',
        'numero',
        'genere_at',
    ];

    protected $casts = [
        'genere_at' => 'datetime',
    ];

    public function mouvement(): BelongsTo
    {
        return $this->belongsTo(
            MouvementMinerai::class,
            'mouvement_id'
        );
    }
}
