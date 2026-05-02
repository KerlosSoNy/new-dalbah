<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ContactRequestPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Contact Requests', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ContactRequest $contactRequest): bool
    {
        return $user->hasPermissionTo('View Contact Requests', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ContactRequest $contactRequest): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ContactRequest $contactRequest): bool
    {
        return $user->hasPermissionTo('Delete Contact Requests', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ContactRequest $contactRequest): bool
    {
        return $user->hasPermissionTo('Restore Articles', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ContactRequest $contactRequest): bool
    {
        return $user->hasPermissionTo('Delete Articles', 'web');
    }

    /**
     * Determine whether the user can bulk delete models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('Delete Contact Requests', 'web');
    }

    /**
     * Determine whether the user can bulk restore models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->hasPermissionTo('Restore Contact Requests', 'web');
    }

    /**
     * Determine whether the user can bulk force delete models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->hasPermissionTo('Delete Contact Requests', 'web');
    }
}
