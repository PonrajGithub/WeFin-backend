<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'admin_id',
        'name',
        'phone',
        'address',
        'city',
        'age',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
