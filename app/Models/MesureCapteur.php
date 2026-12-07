<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MesureCapteur extends Model
{
    protected $table = 'mesures_capteur';

    protected $fillable = [
        'releve_id',
        'type_capteur_id',
        'valeur',
        'mesure_at',
    ];

    protected $casts = [
        'valeur' => 'decimal:4',
        'mesure_at' => 'datetime',
    ];

    public function releve(): BelongsTo
    {
        return $this->belongsTo(ReleveForage::class, 'releve_id');
    }

    public function typeCapteur(): BelongsTo
    {
        return $this->belongsTo(TypeCapteur::class, 'type_capteur_id');
    }
}
