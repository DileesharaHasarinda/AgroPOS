<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\Syncable;

class Supplier extends Model
{
    use HasFactory;
    use Syncable;

    protected $fillable = ['name', 'contact_person', 'phone', 'email', 'address'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
