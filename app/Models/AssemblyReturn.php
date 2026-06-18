<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssemblyReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number', 'assembly_work_order_id', 'return_date', 'reason',
        'status', 'created_by', 'approved_by', 'approved_at', 'rejection_note',
    ];

    protected $casts = [
        'return_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function workOrder()
    {
        return $this->belongsTo(AssemblyWorkOrder::class, 'assembly_work_order_id');
    }

    public function items()
    {
        return $this->hasMany(AssemblyReturnItem::class);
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
