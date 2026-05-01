<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $appointments = [
            ['patient_id' => 1, 'doctor_id' => 1, 'service_id' => 2, 'appointment_date' => now()->format('Y-m-d'), 'appointment_time' => '09:30:00', 'status' => 'confirmed'],
            ['patient_id' => 2, 'doctor_id' => 2, 'service_id' => 3, 'appointment_date' => now()->format('Y-m-d'), 'appointment_time' => '10:00:00', 'status' => 'pending'],
            ['patient_id' => 3, 'doctor_id' => 3, 'service_id' => 4, 'appointment_date' => now()->addDay()->format('Y-m-d'), 'appointment_time' => '14:00:00', 'status' => 'confirmed'],
            ['patient_id' => 4, 'doctor_id' => 4, 'service_id' => 5, 'appointment_date' => now()->addDays(2)->format('Y-m-d'), 'appointment_time' => '11:00:00', 'status' => 'pending'],
            ['patient_id' => 5, 'doctor_id' => 1, 'service_id' => 1, 'appointment_date' => now()->subDay()->format('Y-m-d'), 'appointment_time' => '16:00:00', 'status' => 'completed'],
            ['patient_id' => 1, 'doctor_id' => 3, 'service_id' => 4, 'appointment_date' => now()->addDays(3)->format('Y-m-d'), 'appointment_time' => '10:30:00', 'status' => 'confirmed'],
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }
    }
}
