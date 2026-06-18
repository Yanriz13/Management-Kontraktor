<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\Gudang;
use App\Http\Controllers\Engineer;
use App\Http\Controllers\QC;
use App\Http\Controllers\Operator;
use App\Http\Controllers\LicenseManager;
use App\Http\Controllers\Auditor;
use Illuminate\Support\Facades\Route;

// =====================================================
// AUTH ROUTES
// =====================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// License Invalid/Expired pages
Route::get('/license/invalid', function () {
    return view('license.invalid');
})->name('license.invalid');

Route::get('/license/expired', function () {
    return view('license.expired');
})->name('license.expired');

// =====================================================
// MAIN DASHBOARD (redirect berdasarkan role)
// =====================================================
Route::middleware(['auth', 'check.license'])->get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('super-admin')) return redirect()->route('super-admin.dashboard');
    if ($user->hasRole('admin-gudang')) return redirect()->route('gudang.dashboard');
    if ($user->hasRole('engineer')) return redirect()->route('engineer.dashboard');
    if ($user->hasRole('qc')) return redirect()->route('qc.dashboard');
    if ($user->hasRole('operator')) return redirect()->route('operator.dashboard');
    if ($user->hasRole('license-manager')) return redirect()->route('license-manager.dashboard');
    if ($user->hasRole('auditor')) return redirect()->route('auditor.dashboard');
    abort(403);
})->name('dashboard');

Route::middleware(['auth', 'check.license'])->get('/', function () {
    return redirect()->route('dashboard');
});

// =====================================================
// SUPER ADMIN ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:super-admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::get('dashboard', [SuperAdmin\DashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::resource('users', SuperAdmin\UserController::class);

        // Roles
        Route::resource('roles', SuperAdmin\RoleController::class);

        // Vendors
        Route::resource('vendors', SuperAdmin\VendorController::class);

        // Materials
        Route::resource('materials', SuperAdmin\MaterialController::class);

        // Locations
        Route::resource('locations', SuperAdmin\LocationController::class);

        // Formulas
        Route::resource('formulas', SuperAdmin\FormulaController::class);

        // Licenses
        Route::resource('licenses', SuperAdmin\LicenseController::class);

        // Monitoring (all activities)
        Route::get('monitoring', [SuperAdmin\DashboardController::class, 'monitoring'])->name('monitoring');
    });

// =====================================================
// ADMIN GUDANG ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:admin-gudang|super-admin'])
    ->prefix('gudang')
    ->name('gudang.')
    ->group(function () {
        Route::get('dashboard', [Gudang\DashboardController::class, 'index'])->name('dashboard');

        // Material Masuk
        Route::resource('material-masuk', Gudang\MaterialReceiptController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['material-masuk' => 'materialReceipt']);
        Route::post('material-masuk/{materialReceipt}/confirm', [Gudang\MaterialReceiptController::class, 'confirm'])
            ->name('material-masuk.confirm');

        // Material Keluar
        Route::resource('material-keluar', Gudang\MaterialIssueController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['material-keluar' => 'materialIssue']);
        Route::post('material-keluar/{materialIssue}/confirm', [Gudang\MaterialIssueController::class, 'confirm'])
            ->name('material-keluar.confirm');

        // Lokasi Stock
        Route::get('lokasi-stock', [Gudang\StockLocationController::class, 'index'])->name('lokasi-stock.index');

        // Stock Opname
        Route::resource('stock-opname', Gudang\StockOpnameController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['stock-opname' => 'stockOpname']);
    });

// =====================================================
// ENGINEER ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:engineer|super-admin'])
    ->prefix('engineer')
    ->name('engineer.')
    ->group(function () {
        Route::get('dashboard', [Engineer\DashboardController::class, 'index'])->name('dashboard');

        // BOM
        Route::resource('bom', Engineer\BomController::class);

        // Formula
        Route::resource('formula', Engineer\FormulaController::class);

        // Assembly Work Order
        Route::resource('awo', Engineer\AssemblyWorkOrderController::class)
            ->parameters(['awo' => 'assemblyWorkOrder']);
    });

// =====================================================
// QC ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:qc|super-admin'])
    ->prefix('qc')
    ->name('qc.')
    ->group(function () {
        Route::get('dashboard', [QC\DashboardController::class, 'index'])->name('dashboard');

        // Approval Assembly
        Route::get('approval-assembly', [QC\ApprovalAssemblyController::class, 'index'])->name('approval-assembly.index');
        Route::get('approval-assembly/{assemblyWorkOrder}', [QC\ApprovalAssemblyController::class, 'show'])->name('approval-assembly.show');
        Route::post('approval-assembly/{assemblyWorkOrder}/approve', [QC\ApprovalAssemblyController::class, 'approve'])->name('approval-assembly.approve');
        Route::post('approval-assembly/{assemblyWorkOrder}/reject', [QC\ApprovalAssemblyController::class, 'reject'])->name('approval-assembly.reject');

        // Approval Formula
        Route::get('approval-formula', [QC\ApprovalFormulaController::class, 'index'])->name('approval-formula.index');
        Route::get('approval-formula/{formula}', [QC\ApprovalFormulaController::class, 'show'])->name('approval-formula.show');
        Route::post('approval-formula/{formula}/approve', [QC\ApprovalFormulaController::class, 'approve'])->name('approval-formula.approve');
        Route::post('approval-formula/{formula}/reject', [QC\ApprovalFormulaController::class, 'reject'])->name('approval-formula.reject');

        // Return Material
        Route::get('return-material', [QC\ReturnMaterialController::class, 'index'])->name('return-material.index');
        Route::get('return-material/{assemblyReturn}', [QC\ReturnMaterialController::class, 'show'])->name('return-material.show');
        Route::post('return-material/{assemblyReturn}/approve', [QC\ReturnMaterialController::class, 'approve'])->name('return-material.approve');
        Route::post('return-material/{assemblyReturn}/reject', [QC\ReturnMaterialController::class, 'reject'])->name('return-material.reject');
    });

// =====================================================
// OPERATOR ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:operator|super-admin'])
    ->prefix('operator')
    ->name('operator.')
    ->group(function () {
        Route::get('dashboard', [Operator\DashboardController::class, 'index'])->name('dashboard');

        // Assembly
        Route::get('assembly', [Operator\AssemblyController::class, 'index'])->name('assembly.index');
        Route::get('assembly/{assemblyWorkOrder}', [Operator\AssemblyController::class, 'show'])->name('assembly.show');
        Route::post('assembly/{assemblyWorkOrder}/start', [Operator\AssemblyController::class, 'start'])->name('assembly.start');
        Route::post('assembly/{assemblyWorkOrder}/complete', [Operator\AssemblyController::class, 'complete'])->name('assembly.complete');

        // Scan QR
        Route::get('scan-qr', [Operator\ScanQrController::class, 'index'])->name('scan-qr.index');
        Route::post('scan-qr', [Operator\ScanQrController::class, 'scan'])->name('scan-qr.scan');

        // Return Material
        Route::get('return-material', [Operator\ReturnMaterialController::class, 'index'])->name('return-material.index');
        Route::get('return-material/create', [Operator\ReturnMaterialController::class, 'create'])->name('return-material.create');
        Route::post('return-material', [Operator\ReturnMaterialController::class, 'store'])->name('return-material.store');
    });

// =====================================================
// LICENSE MANAGER ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:license-manager|super-admin'])
    ->prefix('license-manager')
    ->name('license-manager.')
    ->group(function () {
        Route::get('dashboard', [LicenseManager\DashboardController::class, 'index'])->name('dashboard');

        // License Key
        Route::get('license-key', [LicenseManager\LicenseKeyController::class, 'index'])->name('license-key.index');
        Route::get('license-key/{license}', [LicenseManager\LicenseKeyController::class, 'show'])->name('license-key.show');

        // Aktivasi
        Route::get('aktivasi', [LicenseManager\ActivationController::class, 'index'])->name('aktivasi.index');
        Route::get('aktivasi/create', [LicenseManager\ActivationController::class, 'create'])->name('aktivasi.create');
        Route::post('aktivasi', [LicenseManager\ActivationController::class, 'store'])->name('aktivasi.store');
        Route::post('aktivasi/{licenseActivation}/revoke', [LicenseManager\ActivationController::class, 'revoke'])->name('aktivasi.revoke');
    });

// =====================================================
// AUDITOR ROUTES
// =====================================================
Route::middleware(['auth', 'check.license', 'role:auditor|super-admin'])
    ->prefix('auditor')
    ->name('auditor.')
    ->group(function () {
        Route::get('dashboard', [Auditor\DashboardController::class, 'index'])->name('dashboard');

        // Audit Log
        Route::get('audit-log', [Auditor\AuditLogController::class, 'index'])->name('audit-log.index');
        Route::get('audit-log/{activity}', [Auditor\AuditLogController::class, 'show'])->name('audit-log.show');

        // Project Audit
        Route::resource('project-audit', Auditor\ProjectAuditController::class);
        Route::get('project-audit/{projectAudit}/pdf', [Auditor\ProjectAuditController::class, 'downloadPdf'])->name('project-audit.pdf');

        // Report
        Route::get('report', [Auditor\ReportController::class, 'index'])->name('report.index');
        Route::get('report/activity', [Auditor\ReportController::class, 'activityReport'])->name('report.activity');
        Route::get('report/activity/pdf', [Auditor\ReportController::class, 'activityReportPdf'])->name('report.activity.pdf');
        Route::get('report/material', [Auditor\ReportController::class, 'materialReport'])->name('report.material');
        Route::get('report/material/pdf', [Auditor\ReportController::class, 'materialReportPdf'])->name('report.material.pdf');
    });
