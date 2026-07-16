<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Core Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $hrManager = Role::firstOrCreate(['name' => 'hr_manager', 'guard_name' => 'web']);
        $financeManager = Role::firstOrCreate(['name' => 'finance_manager', 'guard_name' => 'web']);
        $employee = Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']);

        // 2. Define permissions list
        $entities = [
            'Appraisal',
            'Attendance',
            'Branch',
            'Company',
            'Department',
            'Employee',
            'Kpi',
            'LeaveRequest',
            'LeaveType',
            'OvertimeRequest',
            'Payroll',
            'Position',
            'Role',
            'Shift',
            'User',
        ];

        $actions = [
            'view_any',
            'view',
            'create',
            'update',
            'delete',
            'delete_any',
            'restore',
            'force_delete',
        ];

        $allPermissions = [];
        foreach ($entities as $entity) {
            foreach ($actions as $action) {
                $permissionName = $action . '_' . strtolower($entity);
                $permission = Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
                $allPermissions[] = $permission;
            }
        }

        // Assign all permissions to super_admin
        $superAdmin->givePermissionTo($allPermissions);
    }
}