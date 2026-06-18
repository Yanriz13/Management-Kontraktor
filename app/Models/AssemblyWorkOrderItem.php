<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssemblyWorkOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'assembly_work_order_id', 'material_id', 'location_id',
        'planned_quantity', 'actual_quantity', 'unit',
    ];

    public function workOrder()
    {
        return $this->belongsTo(AssemblyWorkOrder::class, 'assembly_work_order_id');
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
