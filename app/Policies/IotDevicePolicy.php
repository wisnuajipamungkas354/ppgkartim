<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\IotDevice;
use Illuminate\Auth\Access\HandlesAuthorization;

class IotDevicePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:IotDevice');
    }

    public function view(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('View:IotDevice');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:IotDevice');
    }

    public function update(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('Update:IotDevice');
    }

    public function delete(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('Delete:IotDevice');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:IotDevice');
    }

    public function restore(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('Restore:IotDevice');
    }

    public function forceDelete(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('ForceDelete:IotDevice');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:IotDevice');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:IotDevice');
    }

    public function replicate(AuthUser $authUser, IotDevice $iotDevice): bool
    {
        return $authUser->can('Replicate:IotDevice');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:IotDevice');
    }

}