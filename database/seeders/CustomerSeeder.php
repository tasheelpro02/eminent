<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            ['company_en' => 'Abdul Rahman Trading', 'emirates' => 'Dubai', 'category' => '1', 'mohre_number' => 'MOH-12345', 'license_number' => 'LIC-98765', 'mobile_number' => '+971 50 123 4567', 'email' => 'info@abdulrahman.ae'],
            ['company_en' => 'Noura Ali General Trading', 'emirates' => 'Abu Dhabi', 'category' => '2', 'mohre_number' => 'MOH-67890', 'license_number' => 'LIC-54321', 'mobile_number' => '+971 55 987 6543', 'email' => 'noura.ali@example.ae'],
            ['company_en' => 'TechSource LLC', 'emirates' => 'Sharjah', 'category' => '1', 'mohre_number' => 'MOH-11223', 'license_number' => 'LIC-44556', 'mobile_number' => '+971 56 234 5678', 'email' => 'contact@techsource.ae'],
            ['company_en' => 'Al Jaber Group', 'emirates' => 'Dubai', 'category' => '3', 'mohre_number' => 'MOH-99887', 'license_number' => 'LIC-77665', 'mobile_number' => '+971 52 334 4556', 'email' => 'info@aljaber.ae'],
            ['company_en' => 'Gulf Medical Supplies', 'emirates' => 'Ajman', 'category' => '2', 'mohre_number' => 'MOH-44556', 'license_number' => 'LIC-22334', 'mobile_number' => '+971 54 667 7889', 'email' => 'sales@gulfmedical.ae'],
            ['company_en' => 'Emirates Education Consultancy', 'emirates' => 'RAK', 'category' => '1', 'mohre_number' => 'MOH-33221', 'license_number' => 'LIC-99887', 'mobile_number' => '+971 58 112 2334', 'email' => 'info@emiratesedu.ae']
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
