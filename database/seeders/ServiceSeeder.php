<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['code' => 'MOH-101', 'category' => 'MoHRE', 'name' => 'Work permit issuance (standard)', 'gov_fee' => 100.00, 'trans_fee' => 20.00, 'service_fee' => 30.00, 'other_charges' => 5.00],
            ['code' => 'IMM-205', 'category' => 'Immigration', 'name' => 'Visa extension (30 days)', 'gov_fee' => 200.00, 'trans_fee' => 25.00, 'service_fee' => 40.00, 'other_charges' => 10.00],
            ['code' => 'EC-442', 'category' => 'Economic Department', 'name' => 'Trade license renewal', 'gov_fee' => 500.00, 'trans_fee' => 50.00, 'service_fee' => 75.00, 'other_charges' => 20.00],
            ['code' => 'MUN-079', 'category' => 'Municipality', 'name' => 'Building permit (residential)', 'gov_fee' => 300.00, 'trans_fee' => 30.00, 'service_fee' => 50.00, 'other_charges' => 15.00],
            ['code' => 'ICP-913', 'category' => 'ICP-Federal Authority', 'name' => 'Passport renewal (adult)', 'gov_fee' => 150.00, 'trans_fee' => 15.00, 'service_fee' => 25.00, 'other_charges' => 5.00],
            ['code' => 'OTH-001', 'category' => 'Others', 'name' => 'Notary public attestation', 'gov_fee' => 50.00, 'trans_fee' => 10.00, 'service_fee' => 15.00, 'other_charges' => 2.00],
            ['code' => 'MOH-887', 'category' => 'MoHRE', 'name' => 'Employee contract cancellation', 'gov_fee' => 75.00, 'trans_fee' => 10.00, 'service_fee' => 20.00, 'other_charges' => 0.00],
            ['code' => 'ICP-222', 'category' => 'ICP-Federal Authority', 'name' => 'Emirates ID renewal', 'gov_fee' => 120.00, 'trans_fee' => 8.00, 'service_fee' => 15.00, 'other_charges' => 2.50],
            ['code' => 'MUN-364', 'category' => 'Municipality', 'name' => 'Property registration', 'gov_fee' => 420.00, 'trans_fee' => 40.00, 'service_fee' => 60.00, 'other_charges' => 12.00]
        ];

        foreach ($services as $service) {
            \App\Models\Service::create($service);
        }
    }
}
