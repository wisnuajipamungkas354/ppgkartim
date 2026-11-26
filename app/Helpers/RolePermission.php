<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermission
{
    public static function can(string $permission): ?bool
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        // Biarkan Gate lain menangani ability
        // yang bukan permission aplikasi.
        if (! Permission::where('name', $permission)->exists()) {
            return null;
        }

        $activeRoleId = session('active_role_id');

        if (!$activeRoleId) {
            return false;
        }

        $role = Role::with('permissions')->find($activeRoleId);

        return $role?->permissions->contains('name', $permission) ?? false;
    }
}
