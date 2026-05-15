<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['image_path','product_type','name','platform', 'price', 'stock_quantity','description'];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'product_ordereds', 'order_id')
                    ->withPivot('ordered_quantity');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function branches()
    {
        return $this->hasMany(ProductInBranch::class, 'product_id');
    }
    
}
