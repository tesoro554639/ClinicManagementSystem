<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'appointment_id',
        'total_amount',
        'amount_paid',
        'balance',
        'status'
    ];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
