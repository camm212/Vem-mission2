<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transporteur extends Model
{
    protected $table = 'transporteurs';

    protected $fillable = [
        'nom',
        'telephone',
        'email',
    ];

    public function mouvementsMinerai(): HasMany
    {
        return $this->hasMany(
            MouvementMinerai::class,
            'transporteur_id'
        );
    }
}
