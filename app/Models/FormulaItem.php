<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormulaItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'formula_id', 'material_id', 'quantity', 'unit', 'notes',
    ];

    public function formula()
    {
        return $this->belongsTo(Formula::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
