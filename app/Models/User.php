<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'matricule',
        'name',
        'email',
        'password',
        'poste',
        'site_id',
        'plafond_validation_achat',
        'actif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'plafond_validation_achat' => 'decimal:2',
            'actif' => 'boolean',
        ];
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function mouvementStocks()
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function peutValiderCommande(float $montant): bool
    {
        if (!$this->actif) {
            return false;
        }
        if ($this->hasRole('admin')) {
            return true;
        }
        return (float) $this->plafond_validation_achat >= $montant;
    }
}
