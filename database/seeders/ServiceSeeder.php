<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'General Consultation', 'consultation_fee' => 50.00],
            ['name' => 'Cardiology Consultation', 'consultation_fee' => 150.00],
            ['name' => 'Dermatology Consultation', 'consultation_fee' => 100.00],
            ['name' => 'Pediatric Consultation', 'consultation_fee' => 80.00],
            ['name' => 'Orthopedic Consultation', 'consultation_fee' => 200.00],
            ['name' => 'Laboratory Test', 'consultation_fee' => 75.00],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
