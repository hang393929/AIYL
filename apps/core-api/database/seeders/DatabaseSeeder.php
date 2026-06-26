<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Hospital;
use App\Models\HospitalDepartment;
use App\Models\Organization;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Store;
use App\Models\User;
use App\Models\UserDataScope;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $company = Organization::query()->updateOrCreate(
            ['organization_no' => 'ORG-ROOT-001'],
            ['name' => '安心母婴健康管理总公司', 'type' => 'headquarters', 'status' => 'active']
        );

        $east = Organization::query()->updateOrCreate(
            ['organization_no' => 'ORG-REGION-001'],
            ['name' => '华东一区', 'type' => 'region', 'parent_id' => $company->id, 'sort_order' => 1, 'status' => 'active']
        );

        $south = Organization::query()->updateOrCreate(
            ['organization_no' => 'ORG-REGION-002'],
            ['name' => '华南一区', 'type' => 'region', 'parent_id' => $company->id, 'sort_order' => 2, 'status' => 'active']
        );

        $operations = Department::query()->updateOrCreate(
            ['department_no' => 'DEPT-OPS-001'],
            ['organization_id' => $company->id, 'name' => '总部运营部', 'status' => 'active']
        );

        $finance = Department::query()->updateOrCreate(
            ['department_no' => 'DEPT-FIN-001'],
            ['organization_id' => $company->id, 'name' => '财务管理部', 'status' => 'active']
        );

        $stores = collect([
            ['store_no' => 'STORE-SH-001', 'organization_id' => $east->id, 'name' => '上海静安调理中心', 'address' => '上海市静安区健康路 88 号'],
            ['store_no' => 'STORE-HZ-001', 'organization_id' => $east->id, 'name' => '杭州西湖产后恢复中心', 'address' => '杭州市西湖区湖滨路 66 号'],
            ['store_no' => 'STORE-SZ-001', 'organization_id' => $south->id, 'name' => '深圳南山母婴护理中心', 'address' => '深圳市南山区海德三道 99 号'],
        ])->map(fn (array $store) => Store::query()->updateOrCreate(
            ['store_no' => $store['store_no']],
            [...$store, 'phone' => '400-800-1000', 'status' => 'active']
        ));

        $hospitals = collect([
            ['hospital_no' => 'HOSP-SH-001', 'organization_id' => $east->id, 'name' => '上海协作妇幼健康点'],
            ['hospital_no' => 'HOSP-SZ-001', 'organization_id' => $south->id, 'name' => '深圳协作产康服务点'],
        ])->map(function (array $hospital) {
            $created = Hospital::query()->updateOrCreate(
                ['hospital_no' => $hospital['hospital_no']],
                [...$hospital, 'contact_name' => '渠道负责人', 'status' => 'active']
            );

            HospitalDepartment::query()->updateOrCreate(
                ['hospital_department_no' => $hospital['hospital_no'].'-OB'],
                ['hospital_id' => $created->id, 'name' => '产后随访科', 'status' => 'active']
            );

            return $created;
        });

        $permissions = $this->seedPermissions();
        $roles = $this->seedRoles($permissions);

        $admin = User::query()->updateOrCreate(
            ['email' => env('DEFAULT_ADMIN_EMAIL', 'admin@example.com')],
            [
                'employee_no' => 'EMP-ADMIN-001',
                'organization_id' => $company->id,
                'department_id' => $operations->id,
                'name' => '系统管理员',
                'password' => Hash::make(env('DEFAULT_ADMIN_PASSWORD', 'Admin@123456')),
                'status' => 'active',
            ]
        );
        $admin->roles()->sync([$roles['super_admin']->id]);

        UserDataScope::query()->updateOrCreate(
            ['user_id' => $admin->id, 'scope_type' => 'all'],
            ['organization_id' => $company->id, 'status' => 'active']
        );

        $staffRoles = collect($roles)->except('super_admin')->values();
        for ($i = 1; $i <= 19; $i++) {
            $store = $stores[($i - 1) % $stores->count()];
            $role = $staffRoles[($i - 1) % $staffRoles->count()];
            $user = User::query()->updateOrCreate(
                ['employee_no' => sprintf('EMP-%03d', $i)],
                [
                    'organization_id' => $store->organization_id,
                    'department_id' => $i % 5 === 0 ? $finance->id : $operations->id,
                    'store_id' => $store->id,
                    'hospital_id' => $i % 4 === 0 ? $hospitals[($i - 1) % $hospitals->count()]->id : null,
                    'name' => '演示员工'.$i,
                    'email' => sprintf('staff%02d@example.com', $i),
                    'password' => Hash::make('Staff@123456'),
                    'status' => 'active',
                ]
            );

            $user->roles()->sync([$role->id]);
            UserDataScope::query()->updateOrCreate(
                ['user_id' => $user->id, 'scope_type' => $role->data_scope],
                ['organization_id' => $store->organization_id, 'store_id' => $store->id, 'status' => 'active']
            );
        }
    }

    private function seedPermissions(): array
    {
        $permissions = [];
        foreach (config('platform_menus') as $menu) {
            $permissions[] = Permission::query()->updateOrCreate(
                ['code' => 'menu.'.$menu['code']],
                ['name' => $menu['title'], 'type' => 'menu', 'module' => $menu['code'], 'status' => 'active']
            );

            foreach (['create' => '新建', 'update' => '编辑', 'delete' => '删除', 'export' => '导出', 'audit' => '审核'] as $action => $name) {
                $permissions[] = Permission::query()->updateOrCreate(
                    ['code' => "{$menu['code']}.{$action}"],
                    ['name' => "{$menu['title']}{$name}", 'type' => 'button', 'module' => $menu['code'], 'status' => 'active']
                );
            }
        }

        $permissions[] = Permission::query()->updateOrCreate(
            ['code' => 'system.super'],
            ['name' => '超级权限', 'type' => 'api', 'module' => 'system', 'status' => 'active']
        );

        return $permissions;
    }

    private function seedRoles(array $permissions): array
    {
        $definitions = [
            'super_admin' => ['name' => '超级管理员', 'data_scope' => 'all'],
            'owner' => ['name' => '公司老板', 'data_scope' => 'all'],
            'ops' => ['name' => '总部运营', 'data_scope' => 'sub_organization'],
            'store_manager' => ['name' => '门店负责人', 'data_scope' => 'current_store'],
            'finance' => ['name' => '财务人员', 'data_scope' => 'current_organization'],
            'advisor' => ['name' => '健康顾问', 'data_scope' => 'own_customers'],
            'therapist' => ['name' => '调理师', 'data_scope' => 'own_service'],
            'reviewer' => ['name' => '专业审核人员', 'data_scope' => 'current_organization'],
        ];

        $roles = [];
        foreach ($definitions as $code => $definition) {
            $roles[$code] = Role::query()->updateOrCreate(
                ['code' => $code],
                ['name' => $definition['name'], 'data_scope' => $definition['data_scope'], 'status' => 'active']
            );
        }

        $allPermissionIds = collect($permissions)->pluck('id')->all();
        $roles['super_admin']->permissions()->sync($allPermissionIds);

        foreach (collect($roles)->except('super_admin') as $role) {
            $allowed = collect($permissions)
                ->filter(fn (Permission $permission) => Str::startsWith($permission->code, 'menu.') || in_array($permission->code, ['customers.create', 'reports.audit', 'finance.export'], true))
                ->pluck('id')
                ->all();
            $role->permissions()->sync($allowed);
        }

        return $roles;
    }
}
