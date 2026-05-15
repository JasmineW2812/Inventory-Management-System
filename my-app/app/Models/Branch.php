<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'name',
    ];

    public function staff()
    {
        return $this->hasMany(Staff::class, 'branch_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'branch_id');
    }

    public function productInBranches()
    {
        return $this->hasMany(ProductInBranch::class, 'branch_id');
    }   

}
