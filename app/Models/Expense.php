<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\Syncable;

class Expense extends Model
{
    use Syncable;
    
    protected $fillable = [
        'user_id',
        'expense_date',
        'category',
        'title',
        'amount',
        'payment_method',
        'reference_no',
        'note',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public static function categories(): array
    {
        return [
            'fuel' => 'Fuel Cost',
            'food' => 'Food Cost',
            'transport' => 'Transport Cost',
            'salary' => 'Salary / Staff Cost',
            'rent' => 'Rent',
            'utility' => 'Utility Bills',
            'maintenance' => 'Maintenance',
            'office' => 'Office Expenses',
            'other' => 'Other Expenses',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBetweenDates(Builder $query, $from, $to): Builder
    {
        return $query->whereBetween('expense_date', [
            $from->toDateString(),
            $to->toDateString(),
        ]);
    }

    public function getCategoryNameAttribute(): string
    {
        return self::categories()[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category));
    }
}
