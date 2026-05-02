<?php

namespace App\Policies;

use App\Models\SectionBlock;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SectionBlockPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Section Blocks', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SectionBlock $sectionBlock): bool
    {
        return $user->hasPermissionTo('View Section Blocks', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Section Blocks', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SectionBlock $sectionBlock): bool
    {
        return $user->hasPermissionTo('Update Section Blocks', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SectionBlock $sectionBlock): bool
    {
        return $user->hasPermissionTo('Delete Section Blocks', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SectionBlock $sectionBlock): bool
    {
        return $user->hasPermissionTo('Restore Section Blocks', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SectionBlock $sectionBlock): bool
    {
        return $user->hasPermissionTo('Delete Section Blocks', 'web');
    }
}
