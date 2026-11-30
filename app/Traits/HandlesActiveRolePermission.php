<?php

namespace App\Traits;

use App\Helpers\RolePermission;
use Illuminate\Database\Eloquent\Model;

trait HandlesActiveRolePermission
{
    /**
     * Get the permission key based on action and resource name.
     */
    protected static function permissionKey(string $action): string
    {
        return $action . ':' . static::getPermissionSlug();
    }

    protected static function isCombinedWords($string)
    {
        // lakukan pengecekan regex: apakah ada huruf kapital A-Z setelah karakter pertama
        return preg_match('/[A-Z]/', substr($string, 1));
    }

    /**
     * Get the base slug for permission based on the resource class name.
     * Example: GenerusResource => generus
     */
    protected static function getPermissionSlug(): string
    {
        // Menghilangkan kata Resource
        return str_replace('Resource', '', class_basename(static::class));
    }

    // Filament resource access gates
    public static function canViewAny(): bool
    {
        return RolePermission::can(static::permissionKey('ViewAny'));
    }

    public static function canView(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('View'));
    }

    public static function canCreate(): bool
    {
        return RolePermission::can(static::permissionKey('Create'));
    }

    public static function canEdit(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('Update'));
    }

    public static function canDelete(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('Delete'));
    }

    public static function canForceDelete(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('ForceDelete'));
    }

    public static function canRestore(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('Restore'));
    }

    public static function canReplicate(Model $record): bool
    {
        return RolePermission::can(static::permissionKey('Replicate'));
    }

    public static function canReorder(): bool
    {
        return RolePermission::can(static::permissionKey('Reorder'));
    }
}
