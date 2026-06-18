<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@probis.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Admin Gudang
        $adminGudang = User::firstOrCreate(
            ['email' => 'gudang@probis.com'],
            [
                'name' => 'Admin Gudang',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminGudang->assignRole('admin-gudang');

        // Engineer
        $engineer = User::firstOrCreate(
            ['email' => 'engineer@probis.com'],
            [
                'name' => 'Engineer Utama',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $engineer->assignRole('engineer');

        // QC
        $qc = User::firstOrCreate(
            ['email' => 'qc@probis.com'],
            [
                'name' => 'Quality Control',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $qc->assignRole('qc');

        // Operator
        $operator = User::firstOrCreate(
            ['email' => 'operator@probis.com'],
            [
                'name' => 'Operator Lapangan',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $operator->assignRole('operator');

        // License Manager
        $licenseManager = User::firstOrCreate(
            ['email' => 'license@probis.com'],
            [
                'name' => 'License Manager',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $licenseManager->assignRole('license-manager');

        // Auditor
        $auditor = User::firstOrCreate(
            ['email' => 'auditor@probis.com'],
            [
                'name' => 'Auditor Internal',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $auditor->assignRole('auditor');

        $this->command->info('User default berhasil dibuat!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['super-admin', 'superadmin@probis.com', 'password'],
                ['admin-gudang', 'gudang@probis.com', 'password'],
                ['engineer', 'engineer@probis.com', 'password'],
                ['qc', 'qc@probis.com', 'password'],
                ['operator', 'operator@probis.com', 'password'],
                ['license-manager', 'license@probis.com', 'password'],
                ['auditor', 'auditor@probis.com', 'password'],
            ]
        );
    }
}
