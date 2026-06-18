<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // User Management
            'user.view', 'user.create', 'user.edit', 'user.delete',
            // Role Management
            'role.view', 'role.create', 'role.edit', 'role.delete',
            // Permission Management
            'permission.view', 'permission.manage',
            // Vendor
            'vendor.view', 'vendor.create', 'vendor.edit', 'vendor.delete',
            // Material (Master)
            'material.view', 'material.create', 'material.edit', 'material.delete',
            // Location
            'location.view', 'location.create', 'location.edit', 'location.delete',
            // Formula
            'formula.view', 'formula.create', 'formula.edit', 'formula.delete', 'formula.approve',
            // License
            'license.view', 'license.create', 'license.edit', 'license.delete', 'license.activate',
            // Material Masuk (Receipt)
            'material-receipt.view', 'material-receipt.create', 'material-receipt.confirm',
            // Material Keluar (Issue)
            'material-issue.view', 'material-issue.create', 'material-issue.confirm',
            // Stock
            'stock.view', 'stock.opname',
            // BOM
            'bom.view', 'bom.create', 'bom.edit', 'bom.delete',
            // Assembly Work Order
            'awo.view', 'awo.create', 'awo.edit', 'awo.approve', 'awo.start', 'awo.complete',
            // Assembly Return
            'return.view', 'return.create', 'return.approve',
            // Scan QR
            'scan.qr',
            // Audit
            'audit.view', 'report.view',
            // Monitoring
            'monitoring.view',
            // Settings
            'setting.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // ============ ROLES ============

        // 1. Super Admin - akses semua
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // 2. Admin Gudang
        $adminGudang = Role::firstOrCreate(['name' => 'admin-gudang', 'guard_name' => 'web']);
        $adminGudang->syncPermissions([
            'material-receipt.view', 'material-receipt.create', 'material-receipt.confirm',
            'material-issue.view', 'material-issue.create', 'material-issue.confirm',
            'stock.view', 'stock.opname',
            'location.view',
            'material.view',
            'vendor.view',
        ]);

        // 3. Engineer
        $engineer = Role::firstOrCreate(['name' => 'engineer', 'guard_name' => 'web']);
        $engineer->syncPermissions([
            'bom.view', 'bom.create', 'bom.edit', 'bom.delete',
            'formula.view', 'formula.create', 'formula.edit',
            'awo.view', 'awo.create', 'awo.edit',
            'material.view',
            'location.view',
        ]);

        // 4. QC
        $qc = Role::firstOrCreate(['name' => 'qc', 'guard_name' => 'web']);
        $qc->syncPermissions([
            'awo.view', 'awo.approve',
            'formula.view', 'formula.approve',
            'return.view', 'return.approve',
        ]);

        // 5. Operator
        $operator = Role::firstOrCreate(['name' => 'operator', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'awo.view', 'awo.start', 'awo.complete',
            'scan.qr',
            'return.view', 'return.create',
        ]);

        // 6. License Manager
        $licenseManager = Role::firstOrCreate(['name' => 'license-manager', 'guard_name' => 'web']);
        $licenseManager->syncPermissions([
            'license.view', 'license.create', 'license.edit', 'license.activate',
            'monitoring.view',
        ]);

        // 7. Auditor
        $auditor = Role::firstOrCreate(['name' => 'auditor', 'guard_name' => 'web']);
        $auditor->syncPermissions([
            'audit.view', 'report.view', 'monitoring.view',
        ]);

        $this->command->info('Roles dan Permissions berhasil dibuat!');
        $this->command->table(
            ['Role', 'Jumlah Permission'],
            [
                ['super-admin', $superAdmin->permissions()->count()],
                ['admin-gudang', $adminGudang->permissions()->count()],
                ['engineer', $engineer->permissions()->count()],
                ['qc', $qc->permissions()->count()],
                ['operator', $operator->permissions()->count()],
                ['license-manager', $licenseManager->permissions()->count()],
                ['auditor', $auditor->permissions()->count()],
            ]
        );
    }
}
