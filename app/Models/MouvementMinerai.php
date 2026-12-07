<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MouvementMinerai extends Model
{
    protected $table = 'mouvements_minerai';

    protected $fillable = [
        'type',
        'volume_tonnes',
        'origine',
        'destination',
        'statut',
        'transporteur_id',
        'user_id',
        'date_mouvement',
    ];

    protected $casts = [
        'volume_tonnes' => 'decimal:2',
        'date_mouvement' => 'date',
    ];

    public function transporteur(): BelongsTo
    {
        return $this->belongsTo(Transporteur::class, 'transporteur_id');
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bonTransport(): HasOne
    {
        return $this->hasOne(BonTransport::class, 'mouvement_id');
    }
}
