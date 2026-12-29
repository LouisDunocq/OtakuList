<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\User;

class AvisPolicy
{
    // Tout le monde peut voir les avis (même un visiteur non connecté, d'où ?User)
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Avis $avis): bool
    {
        return true;
    }

    // Tout utilisateur authentifié peut créer un avis
    public function create(User $user): bool
    {
        return true;
    }

    // Le propriétaire de l'avis ou un administrateur
    public function update(User $user, Avis $avis): bool
    {
        return $user->id === $avis->user_id || $user->hasRole('administrateur');
    }

    public function delete(User $user, Avis $avis): bool
    {
        return $this->update($user, $avis);
    }
}
