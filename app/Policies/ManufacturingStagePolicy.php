<?php

namespace App\Policies;

use App\Models\ManufacturingStage;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ManufacturingStagePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManufacturingStage $manufacturingStage): bool
    {
        return $user->hasPermissionTo('View Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManufacturingStage $manufacturingStage): bool
    {
        return $user->hasPermissionTo('Update Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManufacturingStage $manufacturingStage): bool
    {
        return $user->hasPermissionTo('Delete Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManufacturingStage $manufacturingStage): bool
    {
        return $user->hasPermissionTo('Restore Manufacturing Stages', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManufacturingStage $manufacturingStage): bool
    {
        return $user->hasPermissionTo('Delete Manufacturing Stages', 'web');
    }
}
