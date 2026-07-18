<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Syncable;

class SaleItem extends Model
{
    use Syncable;
    
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'sale_unit',
        'unit_label',
        'stock_deducted',
        'unit_price',
        'cost_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'stock_deducted' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
