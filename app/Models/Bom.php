<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bom extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'product_name', 'product_unit', 'product_quantity',
        'description', 'version', 'status', 'created_by', 'approved_by',
        'approved_at', 'rejection_note',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'product_quantity' => 'decimal:4',
    ];

    public function items()
    {
        return $this->hasMany(BomItem::class);
    }

    public function assemblyWorkOrders()
    {
        return $this->hasMany(AssemblyWorkOrder::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }
}
