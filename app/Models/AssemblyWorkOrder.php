<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssemblyWorkOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number', 'bom_id', 'planned_quantity', 'actual_quantity',
        'planned_date', 'actual_date', 'notes', 'qr_code', 'status',
        'created_by', 'approved_by', 'operator_id', 'approved_at',
        'started_at', 'completed_at', 'rejection_note',
    ];

    protected $casts = [
        'planned_date' => 'date',
        'actual_date' => 'date',
        'approved_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function bom()
    {
        return $this->belongsTo(Bom::class);
    }

    public function items()
    {
        return $this->hasMany(AssemblyWorkOrderItem::class);
    }

    public function returns()
    {
        return $this->hasMany(AssemblyReturn::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function operator()
    {
        return $this->belongsTo(\App\Models\User::class, 'operator_id');
    }
}
