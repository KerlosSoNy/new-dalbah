<?php

namespace App\Policies;

use App\Models\OurService;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OurServicePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Our Services', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, OurService $ourService): bool
    {
        return $user->hasPermissionTo('View Our Services', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Our Services', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, OurService $ourService): bool
    {
        return $user->hasPermissionTo('Update Our Services', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, OurService $ourService): bool
    {
        return $user->hasPermissionTo('Delete Our Services', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, OurService $ourService): bool
    {
        return $user->hasPermissionTo('Restore Our Services', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, OurService $ourService): bool
    {
        return $user->hasPermissionTo('Delete Our Services', 'web');
    }
}
