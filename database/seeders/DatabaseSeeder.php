<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminUserSeeder::class,
            MasterDataSeeder::class,
            DummyTransactionalSeeder::class,
        ]);

        // Seed Default Active License
        $superAdmin = \App\Models\User::where('email', 'superadmin@probis.com')->first();
        if ($superAdmin) {
            \App\Models\License::firstOrCreate(
                ['license_key' => 'PROBIS-LIC-12345-67890'],
                [
                    'company_name' => 'PT Kontraktor Modular Indonesia',
                    'contact_email' => 'admin@kontraktormodular.co.id',
                    'contact_phone' => '021-99887766',
                    'max_users' => 20,
                    'issued_at' => now()->subMonth(),
                    'expired_at' => now()->addYear(),
                    'is_active' => true,
                    'features' => ['materials', 'warehouse', 'bom', 'assembly', 'license'],
                    'notes' => 'Lisensi Default Pengembangan',
                    'created_by' => $superAdmin->id,
                ]
            );
        }
    }
}
