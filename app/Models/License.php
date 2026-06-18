<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class License extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'license_key', 'company_name', 'contact_email', 'contact_phone',
        'max_users', 'issued_at', 'expired_at', 'is_active', 'features',
        'notes', 'created_by',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expired_at' => 'date',
        'is_active' => 'boolean',
        'features' => 'array',
    ];

    public function activations()
    {
        return $this->hasMany(LicenseActivation::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function isExpired(): bool
    {
        return $this->expired_at->isPast();
    }

    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired();
    }

    public function getActiveActivationsCountAttribute(): int
    {
        return $this->activations()->where('status', 'active')->count();
    }
}
