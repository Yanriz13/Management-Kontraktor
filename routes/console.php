<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('license:generate {company} {email}', function (string $company, string $email) {
    $superadmin = \App\Models\User::role('super-admin')->first();

    if (!$superadmin) {
        $this->error('Super Admin user not found. Please run db:seed first.');
        return;
    }

    $key = 'PROBIS-LIC-' . strtoupper(Illuminate\Support\Str::random(5)) . '-' . strtoupper(Illuminate\Support\Str::random(5));
    
    $license = \App\Models\License::create([
        'license_key' => $key,
        'company_name' => $company,
        'contact_email' => $email,
        'max_users' => 10,
        'issued_at' => now(),
        'expired_at' => now()->addYear(),
        'is_active' => true,
        'features' => ['materials', 'warehouse', 'bom', 'assembly', 'license'],
        'created_by' => $superadmin->id,
        'notes' => 'Generated via php artisan command.',
    ]);

    $this->info("License key successfully generated!");
    $this->line("Company: <info>{$company}</info>");
    $this->line("Email: <info>{$email}</info>");
    $this->line("License Key: <comment>{$key}</comment>");
})->purpose('Generate a new active license key for a company');
