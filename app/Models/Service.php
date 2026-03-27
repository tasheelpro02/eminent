<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'category',
        'name',
        'gov_fee',
        'trans_fee',
        'service_fee',
        'other_charges'
    ];

    public function getTotalFeeAttribute()
    {
        return $this->gov_fee + $this->trans_fee + $this->service_fee + $this->other_charges;
    }
}

