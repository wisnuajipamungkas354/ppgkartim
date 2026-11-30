<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Generus;
use Illuminate\Auth\Access\HandlesAuthorization;

class GenerusPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Generus');
    }

    public function view(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('View:Generus');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Generus');
    }

    public function update(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('Update:Generus');
    }

    public function delete(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('Delete:Generus');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Generus');
    }

    public function restore(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('Restore:Generus');
    }

    public function forceDelete(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('ForceDelete:Generus');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Generus');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Generus');
    }

    public function replicate(AuthUser $authUser, Generus $generus): bool
    {
        return $authUser->can('Replicate:Generus');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Generus');
    }

}