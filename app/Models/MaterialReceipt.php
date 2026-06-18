<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaterialReceipt extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number', 'reference_number', 'vendor_id', 'receipt_date',
        'notes', 'status', 'created_by', 'confirmed_by', 'confirmed_at',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'confirmed_at' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(MaterialReceiptItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function confirmedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'confirmed_by');
    }
}
