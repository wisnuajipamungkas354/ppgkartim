<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FgdSession;
use Illuminate\Auth\Access\HandlesAuthorization;

class FgdSessionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FgdSession');
    }

    public function view(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('View:FgdSession');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FgdSession');
    }

    public function update(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('Update:FgdSession');
    }

    public function delete(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('Delete:FgdSession');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FgdSession');
    }

    public function restore(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('Restore:FgdSession');
    }

    public function forceDelete(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('ForceDelete:FgdSession');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FgdSession');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FgdSession');
    }

    public function replicate(AuthUser $authUser, FgdSession $fgdSession): bool
    {
        return $authUser->can('Replicate:FgdSession');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FgdSession');
    }

}