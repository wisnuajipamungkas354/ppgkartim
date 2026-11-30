<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PjpReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class PjpReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PjpReport');
    }

    public function view(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('View:PjpReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PjpReport');
    }

    public function update(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('Update:PjpReport');
    }

    public function delete(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('Delete:PjpReport');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PjpReport');
    }

    public function restore(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('Restore:PjpReport');
    }

    public function forceDelete(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('ForceDelete:PjpReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PjpReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PjpReport');
    }

    public function replicate(AuthUser $authUser, PjpReport $pjpReport): bool
    {
        return $authUser->can('Replicate:PjpReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PjpReport');
    }

}