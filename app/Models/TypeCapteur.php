<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeCapteur extends Model
{
    protected $table = 'types_capteur';

    protected $fillable = [
        'nom',
        'unite',
    ];

    public function mesures(): HasMany
    {
        return $this->hasMany(MesureCapteur::class, 'type_capteur_id');
    }
}
