<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\UangKas;
use Illuminate\Auth\Access\HandlesAuthorization;

class UangKasPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:UangKas');
    }

    public function view(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('View:UangKas');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:UangKas');
    }

    public function update(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('Update:UangKas');
    }

    public function delete(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('Delete:UangKas');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:UangKas');
    }

    public function restore(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('Restore:UangKas');
    }

    public function forceDelete(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('ForceDelete:UangKas');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:UangKas');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:UangKas');
    }

    public function replicate(AuthUser $authUser, UangKas $uangKas): bool
    {
        return $authUser->can('Replicate:UangKas');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:UangKas');
    }

}