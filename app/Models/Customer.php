<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'company_en',
        'company_ar',
        'license_number',
        'mohre_number',
        'immigration_card_number',
        'email',
        'mobile_number',
        'owner',
        'eid_number',
        'address',
        'emirates',
        'category',
        'is_pro',
        'attachments',
    ];

    protected $casts = [
        'is_pro' => 'boolean',
        'attachments' => 'array',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

