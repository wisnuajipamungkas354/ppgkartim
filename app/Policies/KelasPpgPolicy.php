<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\KelasPpg;
use Illuminate\Auth\Access\HandlesAuthorization;

class KelasPpgPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KelasPpg');
    }

    public function view(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('View:KelasPpg');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KelasPpg');
    }

    public function update(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('Update:KelasPpg');
    }

    public function delete(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('Delete:KelasPpg');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KelasPpg');
    }

    public function restore(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('Restore:KelasPpg');
    }

    public function forceDelete(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('ForceDelete:KelasPpg');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KelasPpg');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KelasPpg');
    }

    public function replicate(AuthUser $authUser, KelasPpg $kelasPpg): bool
    {
        return $authUser->can('Replicate:KelasPpg');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KelasPpg');
    }

}