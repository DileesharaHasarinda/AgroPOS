<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Syncable;

class CustomerPayment extends Model
{
    use HasFactory;
    use Syncable;

    protected $fillable = ['customer_id', 'user_id', 'amount', 'payment_method', 'note'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
