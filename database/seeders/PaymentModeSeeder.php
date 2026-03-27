<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentMode;

class PaymentModeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modes = [
            ['name' => 'Cash', 'initial_balance' => 5000],
            ['name' => 'Credit Card', 'initial_balance' => 10000],
            ['name' => 'Bank Transfer', 'initial_balance' => 25000],
            ['name' => 'Digital Wallet', 'initial_balance' => 2000],
            ['name' => 'Cheque', 'initial_balance' => 0]
        ];

        foreach ($modes as $mode) {
            PaymentMode::firstOrCreate(['name' => $mode['name']], $mode);
        }
    }
}
