<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Material;
use App\Models\Vendor;
use App\Models\Formula;
use App\Models\FormulaItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Vendors
        $vendors = [
            ['code' => 'VND-001', 'name' => 'PT Maju Bersama', 'contact_person' => 'Budi Santoso', 'phone' => '08123456789', 'email' => 'budi@majubersama.com', 'address' => 'Jl. Industri No. 10, Bekasi', 'status' => 'active'],
            ['code' => 'VND-002', 'name' => 'CV Sumber Makmur', 'contact_person' => 'Siti Rahayu', 'phone' => '08987654321', 'email' => 'siti@sumbermakmur.com', 'address' => 'Jl. Raya Cibitung No. 25, Bekasi', 'status' => 'active'],
            ['code' => 'VND-003', 'name' => 'PT Global Teknik', 'contact_person' => 'Agus Hermawan', 'phone' => '08111234567', 'email' => 'agus@globalteknik.com', 'address' => 'Jl. Gatot Subroto No. 5, Jakarta', 'status' => 'active'],
        ];

        foreach ($vendors as $vendor) {
            Vendor::firstOrCreate(['code' => $vendor['code']], $vendor);
        }

        // Locations
        $locations = [
            ['code' => 'WH-01', 'name' => 'Gudang Utama A', 'type' => 'warehouse', 'description' => 'Gudang utama area A', 'status' => 'active'],
            ['code' => 'WH-02', 'name' => 'Gudang Utama B', 'type' => 'warehouse', 'description' => 'Gudang utama area B', 'status' => 'active'],
            ['code' => 'RK-01', 'name' => 'Rak 01 - Bahan Baku', 'type' => 'rack', 'description' => 'Rak penyimpanan bahan baku', 'status' => 'active'],
            ['code' => 'RK-02', 'name' => 'Rak 02 - Bahan Kimia', 'type' => 'rack', 'description' => 'Rak penyimpanan bahan kimia', 'status' => 'active'],
            ['code' => 'PROD-01', 'name' => 'Area Produksi 1', 'type' => 'area', 'description' => 'Area produksi lantai 1', 'status' => 'active'],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['code' => $location['code']], $location);
        }

        // Materials
        $vendor1 = Vendor::where('code', 'VND-001')->first();
        $vendor2 = Vendor::where('code', 'VND-002')->first();

        $materials = [
            ['code' => 'MAT-001', 'name' => 'Besi Hollow 40x40', 'category' => 'Besi', 'unit' => 'batang', 'price' => 85000, 'min_stock' => 10, 'vendor_id' => $vendor1?->id, 'status' => 'active'],
            ['code' => 'MAT-002', 'name' => 'Pipa Galvanis 3/4"', 'category' => 'Pipa', 'unit' => 'batang', 'price' => 120000, 'min_stock' => 5, 'vendor_id' => $vendor1?->id, 'status' => 'active'],
            ['code' => 'MAT-003', 'name' => 'Cat Primer Abu-abu', 'category' => 'Cat', 'unit' => 'liter', 'price' => 55000, 'min_stock' => 20, 'vendor_id' => $vendor2?->id, 'status' => 'active'],
            ['code' => 'MAT-004', 'name' => 'Baut M10x50', 'category' => 'Fastener', 'unit' => 'pcs', 'price' => 2500, 'min_stock' => 100, 'vendor_id' => $vendor2?->id, 'status' => 'active'],
            ['code' => 'MAT-005', 'name' => 'Elektroda Las AWS E6013', 'category' => 'Consumable', 'unit' => 'kg', 'price' => 45000, 'min_stock' => 15, 'vendor_id' => $vendor1?->id, 'status' => 'active'],
            ['code' => 'MAT-006', 'name' => 'Papan Kayu Pinus 1200x600x18mm', 'category' => 'Kayu', 'unit' => 'lembar', 'price' => 150000, 'min_stock' => 10, 'vendor_id' => $vendor2?->id, 'status' => 'active'],
            ['code' => 'MAT-007', 'name' => 'Paku Kayu 2 Inch', 'category' => 'Fastener', 'unit' => 'kg', 'price' => 25000, 'min_stock' => 5, 'vendor_id' => $vendor2?->id, 'status' => 'active'],
        ];

        foreach ($materials as $material) {
            Material::firstOrCreate(['code' => $material['code']], $material);
        }

        // Seed Dummy Formulas
        $engineer = User::where('email', 'engineer@probis.com')->first() ?? User::first();
        $superAdmin = User::where('email', 'superadmin@probis.com')->first() ?? User::first();
        $qc = User::where('email', 'qc@probis.com')->first() ?? User::first();

        $matHollow = Material::where('code', 'MAT-001')->first();
        $matCat = Material::where('code', 'MAT-003')->first();
        $matBaut = Material::where('code', 'MAT-004')->first();
        $matElektroda = Material::where('code', 'MAT-005')->first();
        $matPapan = Material::where('code', 'MAT-006')->first();
        $matPaku = Material::where('code', 'MAT-007')->first();

        // 1. Formula Meja (Approved)
        if ($matPapan && $matHollow && $matCat && $matPaku && $matBaut) {
            $formulaMeja = Formula::firstOrCreate(
                ['code' => 'FOR-MEJA-001'],
                [
                    'name' => 'Formula Perakitan Meja Kayu Kaki Besi',
                    'description' => 'Formula standardisasi perakitan 1 unit meja kayu dengan papan pinus 1200x600x18mm, kaki hollow besi, paku, dan finishing cat primer.',
                    'status' => 'approved',
                    'created_by' => $engineer?->id ?? 1,
                    'approved_by' => $qc?->id ?? 1,
                    'approved_at' => now(),
                ]
            );

            $formulaMeja->items()->delete();
            $formulaMeja->items()->createMany([
                ['material_id' => $matPapan->id, 'quantity' => 2.0000, 'unit' => 'lembar', 'notes' => 'Papan kayu bagian atas meja'],
                ['material_id' => $matHollow->id, 'quantity' => 1.0000, 'unit' => 'batang', 'notes' => 'Kaki meja hollow besi'],
                ['material_id' => $matCat->id, 'quantity' => 1.0000, 'unit' => 'liter', 'notes' => 'Finishing cat primer abu-abu'],
                ['material_id' => $matPaku->id, 'quantity' => 0.5000, 'unit' => 'kg', 'notes' => 'Paku kayu penguat tambahan'],
                ['material_id' => $matBaut->id, 'quantity' => 8.0000, 'unit' => 'pcs', 'notes' => 'Baut penyambung besi & kayu'],
            ]);
        }

        // 2. Formula Tangga (Draft/Pending QC Approval)
        if ($matHollow && $matElektroda && $matBaut && $matCat) {
            $formulaTangga = Formula::firstOrCreate(
                ['code' => 'FOR-TANGGA-002'],
                [
                    'name' => 'Formula Perakitan Tangga Baja Modular',
                    'description' => 'Formula standardisasi perakitan tangga baja dengan hollow besi, elektroda las, baut, dan finishing cat primer.',
                    'status' => 'draft',
                    'created_by' => $engineer?->id ?? 1,
                ]
            );

            $formulaTangga->items()->delete();
            $formulaTangga->items()->createMany([
                ['material_id' => $matHollow->id, 'quantity' => 4.0000, 'unit' => 'batang', 'notes' => 'Rangka tangga hollow besi'],
                ['material_id' => $matElektroda->id, 'quantity' => 2.0000, 'unit' => 'kg', 'notes' => 'Elektroda las AWS E6013'],
                ['material_id' => $matBaut->id, 'quantity' => 16.0000, 'unit' => 'pcs', 'notes' => 'Baut pengunci sambungan tangga'],
                ['material_id' => $matCat->id, 'quantity' => 3.0000, 'unit' => 'liter', 'notes' => 'Finishing cat primer pelindung karat'],
            ]);
        }

        $this->command->info('Master data & formula seeder berhasil!');
    }
}
