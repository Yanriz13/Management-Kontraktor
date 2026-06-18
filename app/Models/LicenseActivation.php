<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicenseActivation extends Model
{
    use HasFactory;

    protected $fillable = [
        'license_id', 'device_id', 'device_name', 'ip_address',
        'status', 'activated_at', 'revoked_at', 'activated_by',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function license()
    {
        return $this->belongsTo(License::class);
    }

    public function activatedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'activated_by');
    }
}
