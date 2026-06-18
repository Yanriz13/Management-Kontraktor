<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssemblyReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'assembly_return_id', 'material_id', 'location_id', 'quantity', 'unit', 'condition', 'notes',
    ];

    public function assemblyReturn()
    {
        return $this->belongsTo(AssemblyReturn::class);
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
