<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['full_name' => 'John Smith', 'date_of_birth' => '1985-05-15', 'gender' => 'male', 'contact' => '555-0101', 'address' => '123 Main St', 'medical_history' => 'Diabetes Type 2', 'emergency_contact' => '555-9991'],
            ['full_name' => 'Sarah Johnson', 'date_of_birth' => '1992-08-22', 'gender' => 'female', 'contact' => '555-0102', 'address' => '456 Oak Ave', 'medical_history' => 'Hypertension', 'emergency_contact' => '555-9992'],
            ['full_name' => 'Michael Brown', 'date_of_birth' => '1978-12-10', 'gender' => 'male', 'contact' => '555-0103', 'address' => '789 Pine Rd', 'medical_history' => 'Asthma', 'emergency_contact' => '555-9993'],
            ['full_name' => 'Emily Davis', 'date_of_birth' => '1995-03-30', 'gender' => 'female', 'contact' => '555-0104', 'address' => '321 Elm St', 'medical_history' => 'None', 'emergency_contact' => '555-9994'],
            ['full_name' => 'Robert Wilson', 'date_of_birth' => '1965-07-18', 'gender' => 'male', 'contact' => '555-0105', 'address' => '654 Maple Dr', 'medical_history' => 'Heart Disease', 'emergency_contact' => '555-9995'],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }
    }
}
