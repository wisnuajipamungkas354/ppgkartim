<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Daerah;
use Illuminate\Auth\Access\HandlesAuthorization;

class DaerahPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Daerah');
    }

    public function view(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('View:Daerah');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Daerah');
    }

    public function update(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('Update:Daerah');
    }

    public function delete(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('Delete:Daerah');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Daerah');
    }

    public function restore(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('Restore:Daerah');
    }

    public function forceDelete(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('ForceDelete:Daerah');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Daerah');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Daerah');
    }

    public function replicate(AuthUser $authUser, Daerah $daerah): bool
    {
        return $authUser->can('Replicate:Daerah');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Daerah');
    }

}