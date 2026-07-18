<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Syncable;

class Customer extends Model
{
    use HasFactory;
    use Syncable;

    protected $fillable = ['name', 'phone', 'email', 'address', 'due_balance'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    public function unpaidSales()
    {
        return $this->sales()->where('due_amount', '>', 0)->oldest();
    }
}
