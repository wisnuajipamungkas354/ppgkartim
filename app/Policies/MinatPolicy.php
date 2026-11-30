<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Minat;
use Illuminate\Auth\Access\HandlesAuthorization;

class MinatPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Minat');
    }

    public function view(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('View:Minat');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Minat');
    }

    public function update(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('Update:Minat');
    }

    public function delete(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('Delete:Minat');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Minat');
    }

    public function restore(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('Restore:Minat');
    }

    public function forceDelete(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('ForceDelete:Minat');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Minat');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Minat');
    }

    public function replicate(AuthUser $authUser, Minat $minat): bool
    {
        return $authUser->can('Replicate:Minat');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Minat');
    }

}