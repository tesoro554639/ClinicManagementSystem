<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'full_name',
        'specialization',
        'qualifications',
        'schedule_days',
        'schedule_time_start',
        'schedule_time_end'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
