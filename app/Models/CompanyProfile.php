<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'name',
        'trn',
        'registration_number',
        'currency',
        'industry',
        'established_date',
        'phone',
        'email',
        'website',
        'address_line1',
        'address_line2',
        'city',
        'po_box',
        'language',
        'description',
    ];

    protected $casts = [
        'established_date' => 'date',
    ];
}
