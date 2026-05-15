<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    public function customer()
    {
        return $this->hasOne(Customer::class);
    }
    protected $fillable = ['first_name','last_name', 'email',];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id'); 
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }
    
}


