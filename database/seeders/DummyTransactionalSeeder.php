<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Material;
use App\Models\Location;
use App\Models\Vendor;
use App\Models\Formula;
use App\Models\Bom;
use App\Models\AssemblyWorkOrder;
use App\Models\AssemblyReturn;
use App\Models\StockLocation;
use App\Models\MaterialReceipt;
use App\Models\MaterialIssue;
use App\Models\StockOpname;
use App\Models\License;
use App\Models\LicenseActivation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyTransactionalSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        $superAdmin = User::where('email', 'superadmin@probis.com')->first() ?? User::first();
        $gudang = User::where('email', 'gudang@probis.com')->first() ?? User::first();
        $engineer = User::where('email', 'engineer@probis.com')->first() ?? User::first();
        $qc = User::where('email', 'qc@probis.com')->first() ?? User::first();
        $operator = User::where('email', 'operator@probis.com')->first() ?? User::first();
        $licenseMgr = User::where('email', 'license@probis.com')->first() ?? User::first();
        
        // Materials
        $matHollow = Material::where('code', 'MAT-001')->first();
        $matPipa = Material::where('code', 'MAT-002')->first();
        $matCat = Material::where('code', 'MAT-003')->first();
        $matBaut = Material::where('code', 'MAT-004')->first();
        $matElektroda = Material::where('code', 'MAT-005')->first();
        $matPapan = Material::where('code', 'MAT-006')->first();
        $matPaku = Material::where('code', 'MAT-007')->first();

        // Locations
        $locWH1 = Location::where('code', 'WH-01')->first();
        $locWH2 = Location::where('code', 'WH-02')->first();
        $locRK1 = Location::where('code', 'RK-01')->first();
        $locRK2 = Location::where('code', 'RK-02')->first();
        
        // Vendors
        $vendor1 = Vendor::where('code', 'VND-001')->first();
        $vendor2 = Vendor::where('code', 'VND-002')->first();

        // 1. Initial Stock Locations Setup
        $stockLevels = [
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'quantity' => 150.0000],
            ['material_id' => $matPipa->id, 'location_id' => $locWH1->id, 'quantity' => 45.0000],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'quantity' => 200.0000],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'quantity' => 1200.0000],
            ['material_id' => $matElektroda->id, 'location_id' => $locRK2->id, 'quantity' => 75.0000],
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'quantity' => 180.0000],
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'quantity' => 60.0000],
        ];

        foreach ($stockLevels as $level) {
            StockLocation::updateOrCreate(
                ['material_id' => $level['material_id'], 'location_id' => $level['location_id']],
                ['quantity' => $level['quantity']]
            );
        }

        // 2. Material Receipts (Barang Masuk)
        // Receipt 1 (Confirmed)
        $rec1 = MaterialReceipt::firstOrCreate(
            ['document_number' => 'MR-20260601-0001'],
            [
                'reference_number' => 'PO-001',
                'vendor_id' => $vendor1->id,
                'receipt_date' => now()->subDays(15),
                'notes' => 'Penerimaan besi hollow dan pipa awal bulan',
                'status' => 'confirmed',
                'created_by' => $gudang->id,
                'confirmed_by' => $gudang->id,
                'confirmed_at' => now()->subDays(15),
            ]
        );
        $rec1->items()->delete();
        $rec1->items()->createMany([
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'quantity' => 50, 'price' => 85000],
            ['material_id' => $matPipa->id, 'location_id' => $locWH1->id, 'quantity' => 20, 'price' => 120000],
        ]);

        // Receipt 2 (Draft)
        $rec2 = MaterialReceipt::firstOrCreate(
            ['document_number' => 'MR-20260618-0002'],
            [
                'reference_number' => 'PO-002',
                'vendor_id' => $vendor2->id,
                'receipt_date' => now(),
                'notes' => 'Pengiriman papan kayu pinus cadangan',
                'status' => 'draft',
                'created_by' => $gudang->id,
            ]
        );
        $rec2->items()->delete();
        $rec2->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'quantity' => 20, 'price' => 150000],
        ]);

        // 3. Material Issues (Barang Keluar)
        // Issue 1 (Confirmed)
        $iss1 = MaterialIssue::firstOrCreate(
            ['document_number' => 'MI-20260605-0001'],
            [
                'reference_number' => 'REQ-001',
                'issue_date' => now()->subDays(10),
                'notes' => 'Pengeluaran material untuk perakitan meja batch 1',
                'status' => 'confirmed',
                'type' => 'production',
                'created_by' => $gudang->id,
                'confirmed_by' => $gudang->id,
                'confirmed_at' => now()->subDays(10),
            ]
        );
        $iss1->items()->delete();
        $iss1->items()->createMany([
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'quantity' => 10],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'quantity' => 80],
        ]);

        // Issue 2 (Draft)
        $iss2 = MaterialIssue::firstOrCreate(
            ['document_number' => 'MI-20260618-0002'],
            [
                'reference_number' => 'REQ-002',
                'issue_date' => now(),
                'notes' => 'Request material pipa galvanis tambahan',
                'status' => 'draft',
                'type' => 'production',
                'created_by' => $gudang->id,
            ]
        );
        $iss2->items()->delete();
        $iss2->items()->createMany([
            ['material_id' => $matPipa->id, 'location_id' => $locWH1->id, 'quantity' => 5],
        ]);

        // 4. Stock Opname
        $so = StockOpname::firstOrCreate(
            ['document_number' => 'SO-20260618-0001'],
            [
                'opname_date' => now(),
                'location_id' => $locWH1->id,
                'notes' => 'Opname bulanan Gudang Utama A',
                'status' => 'draft',
                'created_by' => $gudang->id,
            ]
        );
        $so->items()->delete();
        $so->items()->createMany([
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'system_quantity' => 150.00, 'actual_quantity' => 150.00, 'difference' => 0.00, 'notes' => 'Cocok'],
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'system_quantity' => 180.00, 'actual_quantity' => 179.00, 'difference' => -1.00, 'notes' => '1 lembar retak dibuang'],
        ]);

        // 5. BOM (Bill of Material)
        $formulaMeja = Formula::where('code', 'FOR-MEJA-001')->first();
        $formulaTangga = Formula::where('code', 'FOR-TANGGA-002')->first();

        // BOM 1 (Active)
        $bomMeja = Bom::firstOrCreate(
            ['code' => 'BOM-MEJA-001'],
            [
                'name' => 'BOM Meja Kayu Pinus v1.0',
                'product_name' => 'Meja Kayu Pinus',
                'product_unit' => 'unit',
                'product_quantity' => 1.0,
                'description' => 'BOM default perakitan meja kayu berdasarkan formula FOR-MEJA-001',
                'version' => '1.0',
                'status' => 'active',
                'created_by' => $engineer->id,
                'approved_by' => $qc->id,
                'approved_at' => now()->subDays(5),
            ]
        );
        $bomMeja->items()->delete();
        $bomMeja->items()->createMany([
            ['material_id' => $matPapan->id, 'quantity' => 2.0, 'unit' => 'lembar', 'waste_percentage' => 0],
            ['material_id' => $matHollow->id, 'quantity' => 1.0, 'unit' => 'batang', 'waste_percentage' => 0],
            ['material_id' => $matCat->id, 'quantity' => 1.0, 'unit' => 'liter', 'waste_percentage' => 5],
            ['material_id' => $matPaku->id, 'quantity' => 0.5, 'unit' => 'kg', 'waste_percentage' => 2],
            ['material_id' => $matBaut->id, 'quantity' => 8.0, 'unit' => 'pcs', 'waste_percentage' => 0],
        ]);

        // BOM 2 (Draft)
        $bomTangga = Bom::firstOrCreate(
            ['code' => 'BOM-TANGGA-002'],
            [
                'name' => 'BOM Tangga Baja Modular v1.0',
                'product_name' => 'Tangga Baja Modular',
                'product_unit' => 'unit',
                'product_quantity' => 1.0,
                'description' => 'BOM rancangan perakitan tangga baja berdasarkan formula FOR-TANGGA-002',
                'version' => '1.0',
                'status' => 'draft',
                'created_by' => $engineer->id,
            ]
        );
        $bomTangga->items()->delete();
        $bomTangga->items()->createMany([
            ['material_id' => $matHollow->id, 'quantity' => 4.0, 'unit' => 'batang', 'waste_percentage' => 0],
            ['material_id' => $matElektroda->id, 'quantity' => 2.0, 'unit' => 'kg', 'waste_percentage' => 10],
            ['material_id' => $matBaut->id, 'quantity' => 16.0, 'unit' => 'pcs', 'waste_percentage' => 0],
            ['material_id' => $matCat->id, 'quantity' => 3.0, 'unit' => 'liter', 'waste_percentage' => 5],
        ]);

        // 6. Assembly Work Orders (AWO)
        // AWO 1 (Completed)
        $awo1 = AssemblyWorkOrder::firstOrCreate(
            ['document_number' => 'AWO-20260601-0001'],
            [
                'bom_id' => $bomMeja->id,
                'planned_quantity' => 10,
                'actual_quantity' => 10,
                'planned_date' => now()->subDays(10),
                'actual_date' => now()->subDays(8),
                'notes' => 'Perakitan meja pesanan PT Wahana',
                'qr_code' => 'awo-uuid-completed-record-001',
                'status' => 'completed',
                'created_by' => $engineer->id,
                'approved_by' => $qc->id,
                'operator_id' => $operator->id,
                'approved_at' => now()->subDays(9),
                'started_at' => now()->subDays(8)->setHour(8),
                'completed_at' => now()->subDays(8)->setHour(16),
            ]
        );
        $awo1->items()->delete();
        $awo1->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'planned_quantity' => 20, 'actual_quantity' => 20, 'unit' => 'lembar'],
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'planned_quantity' => 10, 'actual_quantity' => 10, 'unit' => 'batang'],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'planned_quantity' => 10, 'actual_quantity' => 10, 'unit' => 'liter'],
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'planned_quantity' => 5, 'actual_quantity' => 5, 'unit' => 'kg'],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'planned_quantity' => 80, 'actual_quantity' => 80, 'unit' => 'pcs'],
        ]);

        // AWO 2 (In Progress)
        $awo2 = AssemblyWorkOrder::firstOrCreate(
            ['document_number' => 'AWO-20260618-0002'],
            [
                'bom_id' => $bomMeja->id,
                'planned_quantity' => 5,
                'planned_date' => now(),
                'notes' => 'Perakitan meja stock kantor',
                'qr_code' => 'awo-uuid-inprogress-record-002',
                'status' => 'in_progress',
                'created_by' => $engineer->id,
                'approved_by' => $qc->id,
                'operator_id' => $operator->id,
                'approved_at' => now()->subDay(),
                'started_at' => now()->setHour(9),
            ]
        );
        $awo2->items()->delete();
        $awo2->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'planned_quantity' => 10, 'unit' => 'lembar'],
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'planned_quantity' => 5, 'unit' => 'batang'],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'planned_quantity' => 5, 'unit' => 'liter'],
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'planned_quantity' => 2.5, 'unit' => 'kg'],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'planned_quantity' => 40, 'unit' => 'pcs'],
        ]);

        // AWO 3 (Approved - Ready to Start)
        $awo3 = AssemblyWorkOrder::firstOrCreate(
            ['document_number' => 'AWO-20260618-0003'],
            [
                'bom_id' => $bomMeja->id,
                'planned_quantity' => 8,
                'planned_date' => now()->addDays(2),
                'notes' => 'Perakitan meja kafe',
                'qr_code' => 'awo-uuid-approved-record-003',
                'status' => 'approved',
                'created_by' => $engineer->id,
                'approved_by' => $qc->id,
                'approved_at' => now(),
            ]
        );
        $awo3->items()->delete();
        $awo3->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'planned_quantity' => 16, 'unit' => 'lembar'],
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'planned_quantity' => 8, 'unit' => 'batang'],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'planned_quantity' => 8, 'unit' => 'liter'],
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'planned_quantity' => 4.0, 'unit' => 'kg'],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'planned_quantity' => 64, 'unit' => 'pcs'],
        ]);

        // AWO 4 (Draft - Pending QC)
        $awo4 = AssemblyWorkOrder::firstOrCreate(
            ['document_number' => 'AWO-20260618-0004'],
            [
                'bom_id' => $bomMeja->id,
                'planned_quantity' => 15,
                'planned_date' => now()->addDays(5),
                'notes' => 'Proyek sekolah dasar negeri',
                'qr_code' => 'awo-uuid-draft-record-004',
                'status' => 'draft',
                'created_by' => $engineer->id,
            ]
        );
        $awo4->items()->delete();
        $awo4->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'planned_quantity' => 30, 'unit' => 'lembar'],
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'planned_quantity' => 15, 'unit' => 'batang'],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'planned_quantity' => 15, 'unit' => 'liter'],
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'planned_quantity' => 7.5, 'unit' => 'kg'],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'planned_quantity' => 120, 'unit' => 'pcs'],
        ]);

        // AWO 5 (Rejected)
        $awo5 = AssemblyWorkOrder::firstOrCreate(
            ['document_number' => 'AWO-20260618-0005'],
            [
                'bom_id' => $bomMeja->id,
                'planned_quantity' => 20,
                'planned_date' => now()->addDays(7),
                'notes' => 'Perakitan massal meja pameran',
                'qr_code' => 'awo-uuid-rejected-record-005',
                'status' => 'rejected',
                'created_by' => $engineer->id,
                'approved_by' => $qc->id,
                'approved_at' => now(),
                'rejection_note' => 'Stok bahan baku besi hollow di WH-01 tidak mencukupi untuk memproduksi 20 unit meja.',
            ]
        );
        $awo5->items()->delete();
        $awo5->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'planned_quantity' => 40, 'unit' => 'lembar'],
            ['material_id' => $matHollow->id, 'location_id' => $locWH1->id, 'planned_quantity' => 20, 'unit' => 'batang'],
            ['material_id' => $matCat->id, 'location_id' => $locWH2->id, 'planned_quantity' => 20, 'unit' => 'liter'],
        ]);

        // 7. Assembly Returns (Return Material)
        // Return 1 (Approved)
        $ret1 = AssemblyReturn::firstOrCreate(
            ['document_number' => 'RTN-20260618-0001'],
            [
                'assembly_work_order_id' => $awo1->id,
                'return_date' => now()->subDays(7),
                'reason' => 'Kelebihan material paku dan baut dari lokasi A',
                'status' => 'approved',
                'created_by' => $operator->id,
                'approved_by' => $qc->id,
                'approved_at' => now()->subDays(7),
            ]
        );
        $ret1->items()->delete();
        $ret1->items()->createMany([
            ['material_id' => $matPaku->id, 'location_id' => $locRK1->id, 'quantity' => 1.5000, 'unit' => 'kg', 'condition' => 'good', 'notes' => 'Utuh tidak terpakai'],
            ['material_id' => $matBaut->id, 'location_id' => $locRK1->id, 'quantity' => 12.0000, 'unit' => 'pcs', 'condition' => 'good', 'notes' => 'Sisa perakitan'],
        ]);

        // Return 2 (Draft)
        $ret2 = AssemblyReturn::firstOrCreate(
            ['document_number' => 'RTN-20260618-0002'],
            [
                'assembly_work_order_id' => $awo2->id,
                'return_date' => now(),
                'reason' => 'Pengembalian kayu pinus retak yang cacat dari suplier',
                'status' => 'draft',
                'created_by' => $operator->id,
            ]
        );
        $ret2->items()->delete();
        $ret2->items()->createMany([
            ['material_id' => $matPapan->id, 'location_id' => $locWH1->id, 'quantity' => 1.0000, 'unit' => 'lembar', 'condition' => 'damaged', 'notes' => 'Pecah serat'],
        ]);

        // 8. License Activations
        $license = License::where('license_key', 'PROBIS-LIC-12345-67890')->first();
        if ($license) {
            LicenseActivation::firstOrCreate(
                ['device_id' => 'MAC-99-88-77-66-55-44'],
                [
                    'license_id' => $license->id,
                    'device_name' => 'Tablet Operator Lapangan Line B',
                    'ip_address' => '192.168.10.12',
                    'status' => 'active',
                    'activated_at' => now()->subDays(20),
                    'activated_by' => $licenseMgr->id,
                ]
            );
            
            LicenseActivation::firstOrCreate(
                ['device_id' => 'MAC-11-22-33-44-55-66'],
                [
                    'license_id' => $license->id,
                    'device_name' => 'PC Gudang Utama Lama',
                    'ip_address' => '192.168.10.15',
                    'status' => 'revoked',
                    'activated_at' => now()->subDays(25),
                    'revoked_at' => now()->subDays(5),
                    'activated_by' => $licenseMgr->id,
                ]
            );
        }

        // 9. Activity Logs Mocking (for Auditor Logs)
        activity()->causedBy($engineer)->performedOn($bomMeja)->log("BOM 'BOM-MEJA-001' dibuat");
        activity()->causedBy($qc)->performedOn($bomMeja)->log("BOM 'BOM-MEJA-001' disetujui");
        activity()->causedBy($gudang)->performedOn($rec1)->log("Material Masuk 'MR-20260601-0001' dikonfirmasi");
        activity()->causedBy($operator)->performedOn($awo2)->log("AWO 'AWO-20260618-0002' dimulai oleh operator");

        // 10. Project Contractor Audits Seeding
        $auditor = User::where('email', 'auditor@probis.com')->first() ?? $superAdmin;
        
        \App\Models\ProjectAudit::firstOrCreate(
            ['audit_number' => 'AUD-20260610-KTR1'],
            [
                'assembly_work_order_id' => $awo1->id,
                'auditor_id' => $auditor->id,
                'audit_date' => now()->subDays(8),
                'status' => 'completed',
                'doc_legalitas' => true,
                'doc_rab' => true,
                'doc_time_schedule' => true,
                'doc_kontrak' => true,
                'notes_admin' => 'Dokumen administrasi lengkap dan sah sesuai standar.',
                'financial_progress_physical' => 100.00,
                'financial_billing_invoice' => 75000000.00,
                'financial_markup_check' => false,
                'financial_cost_overrun' => 0,
                'notes_financial' => 'Penagihan invoice termyn mencocokkan kemajuan 100% fisik di lapangan tanpa mark-up.',
                'qc_progress_target' => 100.00,
                'qc_progress_actual' => 100.00,
                'qc_material_quality' => 'good',
                'qc_spec_conformity' => true,
                'notes_quality' => 'Spesifikasi teknis material hollow dan pipa sesuai standar tanpa pengurangan spesifikasi.',
                'k3_compliance' => true,
                'k3_ppe_used' => true,
                'k3_risk_mitigated' => true,
                'notes_k3' => 'Pekerja patuh menggunakan APD lengkap. Tidak ada kecelakaan kerja (zero accident).',
                'resource_worker_count' => 12,
                'resource_heavy_equipment' => 'Forklift Toyota, Welding Machine',
                'resource_duration_days' => 14,
                'notes_resources' => 'Durasi perakitan sesuai jadwal dengan alokasi 12 pekerja lapangan.',
                'general_recommendation' => 'Pekerjaan perakitan diselesaikan tepat waktu dengan kepatuhan administrasi, finansial, dan K3 yang sangat baik.'
            ]
        );

        \App\Models\ProjectAudit::firstOrCreate(
            ['audit_number' => 'AUD-20260618-KTR2'],
            [
                'assembly_work_order_id' => $awo2->id,
                'auditor_id' => $auditor->id,
                'audit_date' => now(),
                'status' => 'draft',
                'doc_legalitas' => true,
                'doc_rab' => true,
                'doc_time_schedule' => false,
                'doc_kontrak' => true,
                'notes_admin' => 'Time schedule proyek belum diserahkan oleh tim pelaksana.',
                'financial_progress_physical' => 45.00,
                'financial_billing_invoice' => 25000000.00,
                'financial_markup_check' => true,
                'financial_cost_overrun' => 3500000.00,
                'notes_financial' => 'Terdapat pembengkakan biaya (cost overrun) sebesar 3.5 juta pada pengadaan papan kayu pinus cadangan.',
                'qc_progress_target' => 55.00,
                'qc_progress_actual' => 45.00,
                'qc_material_quality' => 'fair',
                'qc_spec_conformity' => false,
                'notes_quality' => 'Ditemukan 1 lembar papan kayu pinus retak serat yang tidak layak tetapi sempat dipasang.',
                'k3_compliance' => true,
                'k3_ppe_used' => false,
                'k3_risk_mitigated' => true,
                'notes_k3' => 'Beberapa pekerja pengelasan di lapangan tidak menggunakan kacamata pelindung (APD).',
                'resource_worker_count' => 8,
                'resource_heavy_equipment' => 'Welding Machine, Hand tools',
                'resource_duration_days' => 8,
                'notes_resources' => 'Jumlah pekerja 8 orang, masih kurang dibanding target penawaran yaitu 10 orang.',
                'general_recommendation' => 'Tim pelaksana wajib melengkapi time schedule, mengganti material kayu retak, serta mewajibkan penggunaan kacamata pelindung K3.'
            ]
        );
    }
}
