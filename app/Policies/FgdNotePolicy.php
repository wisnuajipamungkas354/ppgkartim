<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FgdNote;
use Illuminate\Auth\Access\HandlesAuthorization;

class FgdNotePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FgdNote');
    }

    public function view(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('View:FgdNote');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FgdNote');
    }

    public function update(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('Update:FgdNote');
    }

    public function delete(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('Delete:FgdNote');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:FgdNote');
    }

    public function restore(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('Restore:FgdNote');
    }

    public function forceDelete(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('ForceDelete:FgdNote');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:FgdNote');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:FgdNote');
    }

    public function replicate(AuthUser $authUser, FgdNote $fgdNote): bool
    {
        return $authUser->can('Replicate:FgdNote');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:FgdNote');
    }

}