<?php

namespace App\Policies;

use App\Models\BlockContent;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BlockContentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Block Contents', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BlockContent $blockContent): bool
    {
        return $user->hasPermissionTo('View Block Contents', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Block Contents', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BlockContent $blockContent): bool
    {
        return $user->hasPermissionTo('Update Block Contents', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BlockContent $blockContent): bool
    {
        return $user->hasPermissionTo('Delete Block Contents', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BlockContent $blockContent): bool
    {
        return $user->hasPermissionTo('Restore Block Contents', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BlockContent $blockContent): bool
    {
        return $user->hasPermissionTo('Delete Block Contents', 'web');
    }
}
