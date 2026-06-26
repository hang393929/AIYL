<?php

namespace App\Http\Resources;

use App\Models\User;

class UserResource
{
    public static function make(User $user): array
    {
        $user->loadMissing(['organization', 'roles', 'dataScopes']);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'organization_name' => $user->organization?->name ?? '',
            'roles' => $user->roles->pluck('name')->values()->all(),
            'permissions' => $user->permissionCodes(),
            'data_scopes' => $user->dataScopes->pluck('scope_type')->unique()->values()->all(),
        ];
    }
}

