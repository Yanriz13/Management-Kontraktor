<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'name', 'category', 'unit', 'price', 'min_stock',
        'description', 'vendor_id', 'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'min_stock' => 'integer',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function stockLocations()
    {
        return $this->hasMany(StockLocation::class);
    }

    public function bomItems()
    {
        return $this->hasMany(BomItem::class);
    }

    public function formulaItems()
    {
        return $this->hasMany(FormulaItem::class);
    }

    public function getTotalStockAttribute()
    {
        return $this->stockLocations->sum('quantity');
    }
}
