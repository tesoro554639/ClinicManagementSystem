<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['full_name' => 'Dr. Alice Williams', 'specialization' => 'Cardiologist', 'qualifications' => 'MD, FACC', 'schedule_days' => 'Mon-Fri', 'schedule_time_start' => '09:00:00', 'schedule_time_end' => '17:00:00'],
            ['full_name' => 'Dr. James Anderson', 'specialization' => 'Dermatologist', 'qualifications' => 'MD, FAAD', 'schedule_days' => 'Mon-Sat', 'schedule_time_start' => '08:00:00', 'schedule_time_end' => '16:00:00'],
            ['full_name' => 'Dr. Maria Garcia', 'specialization' => 'Pediatrician', 'qualifications' => 'MD, FAAP', 'schedule_days' => 'Mon-Fri', 'schedule_time_start' => '10:00:00', 'schedule_time_end' => '18:00:00'],
            ['full_name' => 'Dr. David Lee', 'specialization' => 'Orthopedic Surgeon', 'qualifications' => 'MD, FACS', 'schedule_days' => 'Tue-Thu', 'schedule_time_start' => '07:00:00', 'schedule_time_end' => '15:00:00'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}
