<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'customer_name',
        'service',
        'task_date',
        'due_date',
        'status',
        'remarks',
    ];


    protected $casts = [
        'task_date' => 'date',
        'due_date' => 'date',
    ];

    public function getPendingDaysAttribute()
    {
        if ($this->status === 'Completed' || $this->status === 'Cancelled') {
            return 0;
        }

        if (!$this->task_date || !$this->due_date) {
            return 0;
        }

        // Return the difference between Date and Current Date (Today) as requested, ensuring no decimals
        return (int) $this->task_date->startOfDay()->diffInDays(now()->startOfDay());
    }



}
