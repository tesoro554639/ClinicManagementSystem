<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'full_name',
        'date_of_birth',
        'gender',
        'contact',
        'address',
        'medical_history',
        'emergency_contact'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
