<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Staff extends Authenticatable
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'role','branch_id'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

}
