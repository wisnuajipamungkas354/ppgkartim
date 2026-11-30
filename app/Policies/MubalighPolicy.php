<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Mubaligh;
use Illuminate\Auth\Access\HandlesAuthorization;

class MubalighPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Mubaligh');
    }

    public function view(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('View:Mubaligh');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Mubaligh');
    }

    public function update(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('Update:Mubaligh');
    }

    public function delete(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('Delete:Mubaligh');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Mubaligh');
    }

    public function restore(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('Restore:Mubaligh');
    }

    public function forceDelete(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('ForceDelete:Mubaligh');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Mubaligh');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Mubaligh');
    }

    public function replicate(AuthUser $authUser, Mubaligh $mubaligh): bool
    {
        return $authUser->can('Replicate:Mubaligh');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Mubaligh');
    }

}