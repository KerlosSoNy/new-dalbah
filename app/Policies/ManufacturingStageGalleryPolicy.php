<?php

namespace App\Policies;

use App\Models\ManufacturingStageGallery;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ManufacturingStageGalleryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ManufacturingStageGallery $manufacturingStageGallery): bool
    {
        return $user->hasPermissionTo('View Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ManufacturingStageGallery $manufacturingStageGallery): bool
    {
        return $user->hasPermissionTo('Update Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ManufacturingStageGallery $manufacturingStageGallery): bool
    {
        return $user->hasPermissionTo('Delete Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ManufacturingStageGallery $manufacturingStageGallery): bool
    {
        return $user->hasPermissionTo('Restore Manufacturing Stage Galleries', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ManufacturingStageGallery $manufacturingStageGallery): bool
    {
        return $user->hasPermissionTo('Delete Manufacturing Stage Galleries', 'web');
    }
}
