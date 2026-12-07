<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relevés effectués par cet utilisateur
    public function releves(): HasMany
    {
        return $this->hasMany(ReleveForage::class, 'operateur_id');
    }

    // Mouvements de stock enregistrés par cet utilisateur
    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class, 'user_id');
    }

    // Commandes créées par cet utilisateur
    public function commandesFournisseurs(): HasMany
    {
        return $this->hasMany(CommandeFournisseur::class, 'user_id');
    }

    // Mouvements de minerai enregistrés par cet utilisateur
    public function mouvementsMinerai(): HasMany
    {
        return $this->hasMany(MouvementMinerai::class, 'user_id');
    }
    public function actualites(): HasMany
    {
        return $this->hasMany(Actualite::class, 'auteur_id');
    }
}
