<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReleveForage extends Model
{
    protected $table = 'releves_forage';

    protected $fillable = [
        'site_id',
        'operateur_id',
        'date_releve',
        'profondeur',
        'observations',
        'anomalies',
    ];

    protected $casts = [
        'date_releve' => 'date',
        'profondeur' => 'decimal:2',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function operateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operateur_id');
    }
    public function mesures(): HasMany
    {
        return $this->hasMany(MesureCapteur::class, 'releve_id');
    }
}
