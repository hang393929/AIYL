<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class MenuService
{
    public function menusFor(User $user): array
    {
        $permissions = collect($user->permissionCodes());

        return collect(config('platform_menus'))
            ->filter(fn (array $menu) => $permissions->contains("menu.{$menu['code']}") || $permissions->contains('system.super'))
            ->values()
            ->map(fn (array $menu, int $index) => [
                'id' => $index + 1,
                'title' => $menu['title'],
                'code' => $menu['code'],
                'path' => $menu['path'],
                'icon' => null,
                'children' => collect($menu['children'])->values()->map(fn (string $title, int $childIndex) => [
                    'id' => (($index + 1) * 1000) + $childIndex + 1,
                    'title' => $title,
                    'code' => "{$menu['code']}.".Str::slug($title),
                    'path' => $childIndex === 0 && $menu['code'] === 'dashboard'
                        ? '/dashboard'
                        : "{$menu['path']}/".($childIndex + 1),
                    'children' => [],
                    'buttons' => $this->buttonsFor($menu['code'], $permissions),
                ])->all(),
                'buttons' => $this->buttonsFor($menu['code'], $permissions),
            ])
            ->all();
    }

    private function buttonsFor(string $module, $permissions): array
    {
        return collect(['create', 'update', 'delete', 'export', 'audit'])
            ->filter(fn (string $action) => $permissions->contains("{$module}.{$action}") || $permissions->contains('system.super'))
            ->values()
            ->all();
    }
}

