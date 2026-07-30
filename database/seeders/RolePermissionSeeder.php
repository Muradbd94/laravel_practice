<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPermission;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator', 'slug' => 'admin']);
        $managerRole = Role::firstOrCreate(['slug' => 'manager'], ['name' => 'Manager', 'slug' => 'manager']);

        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard'],
            ['name' => 'Manage Users', 'slug' => 'manage-users'],
            ['name' => 'View Reports', 'slug' => 'view-reports'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['slug' => $permission['slug']], $permission);
        }

        $dashboardPermission = Permission::where('slug', 'view-dashboard')->first();
        $usersPermission = Permission::where('slug', 'manage-users')->first();
        $reportsPermission = Permission::where('slug', 'view-reports')->first();

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password123'),
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'email' => 'manager@example.com',
                'password' => bcrypt('password123'),
            ]
        );

        UserRole::firstOrCreate(['user_id' => $admin->id, 'role_id' => $adminRole->id]);
        UserRole::firstOrCreate(['user_id' => $manager->id, 'role_id' => $managerRole->id]);

        UserPermission::firstOrCreate(['user_id' => $admin->id, 'permission_id' => $dashboardPermission->id]);
        UserPermission::firstOrCreate(['user_id' => $admin->id, 'permission_id' => $usersPermission->id]);
        UserPermission::firstOrCreate(['user_id' => $admin->id, 'permission_id' => $reportsPermission->id]);
        UserPermission::firstOrCreate(['user_id' => $manager->id, 'permission_id' => $dashboardPermission->id]);
        UserPermission::firstOrCreate(['user_id' => $manager->id, 'permission_id' => $reportsPermission->id]);
    }
}
