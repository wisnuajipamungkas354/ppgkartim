<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\PjpSchedule;
use Illuminate\Auth\Access\HandlesAuthorization;

class PjpSchedulePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:PjpSchedule');
    }

    public function view(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('View:PjpSchedule');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:PjpSchedule');
    }

    public function update(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('Update:PjpSchedule');
    }

    public function delete(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('Delete:PjpSchedule');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:PjpSchedule');
    }

    public function restore(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('Restore:PjpSchedule');
    }

    public function forceDelete(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('ForceDelete:PjpSchedule');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:PjpSchedule');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:PjpSchedule');
    }

    public function replicate(AuthUser $authUser, PjpSchedule $pjpSchedule): bool
    {
        return $authUser->can('Replicate:PjpSchedule');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:PjpSchedule');
    }

}