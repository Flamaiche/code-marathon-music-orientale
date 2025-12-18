<?php

namespace App\Policies;

use App\Models\Avis;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AvisPolicy
{
    use HandlesAuthorization;

    /**
     * L’utilisateur peut mettre à jour son propre avis.
     */
    public function update(User $user, Avis $avis): bool
    {
        return $user->id === $avis->user_id;
    }

    /**
     * Optionnel : l’utilisateur peut supprimer son propre avis.
     */
    public function delete(User $user, Avis $avis): bool
    {
        return $user->id === $avis->user_id;
    }

    // Tu peux ajouter d’autres méthodes (view, create, etc.) plus tard si besoin.
}
