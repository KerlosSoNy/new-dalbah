<?php

namespace App\Policies;

use App\Models\SettingLevel;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SettingLevelPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('View Settings Levels', 'web');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SettingLevel $settingLevel): bool
    {
        return $user->hasPermissionTo('View Settings Levels', 'web');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('Create Settings Levels', 'web');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SettingLevel $settingLevel): bool
    {
        return $user->hasPermissionTo('Update Settings Levels', 'web');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SettingLevel $settingLevel): bool
    {
        return $user->hasPermissionTo('Delete Settings Levels', 'web');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SettingLevel $settingLevel): bool
    {
        return $user->hasPermissionTo('Restore Settings Levels', 'web');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SettingLevel $settingLevel): bool
    {
        return $user->hasPermissionTo('Delete Settings Levels', 'web');
    }
}
