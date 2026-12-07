<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    protected $table = 'sites';

    protected $fillable = ['nom', 'type', 'adresse'];

    public function releves(): HasMany
    {
        return $this->hasMany(ReleveForage::class, 'site_id');
    }
}
