<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialReceiptItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_receipt_id', 'material_id', 'location_id', 'quantity',
        'price', 'batch_number', 'expired_date',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'price' => 'decimal:2',
        'expired_date' => 'date',
    ];

    public function materialReceipt()
    {
        return $this->belongsTo(MaterialReceipt::class);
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
