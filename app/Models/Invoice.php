<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'invoice_date',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function payments()
    {
        return $this->belongsToMany(Payment::class)->withPivot('amount')->withTimestamps();
    }

    public function getRemainingBalanceAttribute()
    {
        $paid = $this->payments()->where('payments.status', 'Received')->sum('invoice_payment.amount');
        return max(0, $this->total_amount - $paid);
    }
}
