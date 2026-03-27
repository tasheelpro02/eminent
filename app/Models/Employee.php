<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'salary',
        'eid_number',
        'address',
        'mobile',
        'email',
        'photo',
        'passport_copy',
        'eid_copy',
        'mol_card',
        'user_id',
    ];

    /**
     * Get the user associated with the employee.
     */
    public function user(): BelongsTo // Added return type hint
    {
        return $this->belongsTo(User::class);
    }
}
