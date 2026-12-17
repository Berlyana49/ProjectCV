<?php

namespace App\Policies;

use App\Models\PortofolioItem;
use App\Models\User;

class PortfolioItemPolicy
{
    /**
     * Determine whether the user can view their own portfolio list.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the portfolio record.
     */
    public function view(User $user, PortofolioItem $portofolioItem): bool
    {
        return (int) $portofolioItem->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can create portfolio records.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the portfolio record.
     */
    public function update(User $user, PortofolioItem $portofolioItem): bool
    {
        return (int) $portofolioItem->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the portfolio record.
     */
    public function delete(User $user, PortofolioItem $portofolioItem): bool
    {
        return (int) $portofolioItem->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can restore the portfolio record.
     */
    public function restore(User $user, PortofolioItem $portofolioItem): bool
    {
        return (int) $portofolioItem->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can permanently delete the portfolio record.
     */
    public function forceDelete(User $user, PortofolioItem $portofolioItem): bool
    {
        return (int) $portofolioItem->user_id === (int) $user->id;
    }
}
