<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Syncable;

class Product extends Model
{
    use HasFactory;
    use Syncable;

    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'sku',
        'unit',
        'cost_price',
        'selling_price',
        'bag_weight',
        'bag_price',
        'kg_price',
        'stock_quantity',
        'reorder_level',
        'description',
        'is_active',
    ];

    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'bag_weight' => 'decimal:3',
        'bag_price' => 'decimal:2',
        'kg_price' => 'decimal:2',
        'stock_quantity' => 'decimal:3',
        'reorder_level' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock_quantity <= (float) $this->reorder_level;
    }

    public function supportsBagSales(): bool
    {
        return (float) $this->bag_weight > 0 && (float) $this->bag_price > 0;
    }

    public function getEffectiveKgPriceAttribute(): float
    {
        return (float) ($this->kg_price ?: $this->selling_price);
    }

    public function getEffectiveBagPriceAttribute(): float
    {
        return (float) $this->bag_price;
    }

    public function getStockUnitLabelAttribute(): string
    {
        return strtoupper($this->unit ?: 'kg');
    }
}
