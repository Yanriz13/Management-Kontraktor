<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaterialIssue extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_number', 'reference_number', 'issue_date', 'notes',
        'status', 'type', 'created_by', 'confirmed_by', 'confirmed_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'confirmed_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(MaterialIssueItem::class);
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
