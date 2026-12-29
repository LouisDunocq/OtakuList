<?php

namespace App\Policies;

use App\Models\Episode;
use App\Models\User;

class EpisodePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Episode $episode): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('contributeur') || $user->hasRole('administrateur');
    }

    public function update(User $user, Episode $episode): bool
    {
        return $user->hasRole('contributeur') || $user->hasRole('administrateur');
    }

    public function delete(User $user, Episode $episode): bool
    {
        return $user->hasRole('contributeur') || $user->hasRole('administrateur');
    }

    public function restore(User $user, Episode $episode): bool
    {
        return false;
    }

    public function forceDelete(User $user, Episode $episode): bool
    {
        return false;
    }
}
