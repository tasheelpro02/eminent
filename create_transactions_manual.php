<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

try {
    // Fix migration record issue
    $servicesInMigrations = DB::table('migrations')
        ->where('migration', 'like', '%create_services_table%')
        ->first();
    
    if (!$servicesInMigrations) {
        echo "Adding services migration record...\n";
        DB::table('migrations')->insert([
            'migration' => '2026_03_15_113949_create_services_table',
            'batch' => 5,
        ]);
    }

    // Create transactions table 
    if (Schema::hasTable('transactions')) {
        echo "Table 'transactions' already exists. Dropping it...\n";
        Schema::drop('transactions');
    }

    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->unsignedBigInteger('customer_id');
        $table->unsignedBigInteger('service_id');
        $table->unsignedBigInteger('user_id');
        $table->string('reference_number')->unique();
        $table->decimal('amount', 15, 2);
        $table->string('payment_method');
        $table->timestamps();
    });

    echo "Table 'transactions' created successfully!\n";

    // Register in migrations table
    $exists = DB::table('migrations')
        ->where('migration', '2026_03_15_130511_create_transactions_table')
        ->exists();

    if (!$exists) {
        DB::table('migrations')->insert([
            'migration' => '2026_03_15_130511_create_transactions_table',
            'batch' => 6,
        ]);
        echo "Migration record added.\n";
    }

    // Seed sample transactions
    $customers = DB::table('customers')->take(5)->get();
    $services = DB::table('services')->take(5)->get();
    $users = DB::table('users')->take(3)->get();

    if ($customers->isEmpty() || $services->isEmpty() || $users->isEmpty()) {
        echo "Not enough seed data (customers/services/users). Skipping seeding.\n";
    } else {
        $paymentMethods = ['Card', 'Bank transfer', 'Cash', 'Cheque'];
        
        for ($i = 1; $i <= 15; $i++) {
            $customer = $customers->random();
            $service = $services->random();
            $user = $users->random();
            
            DB::table('transactions')->insert([
                'date' => date('Y-m-d', strtotime("-{$i} days")),
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'user_id' => $user->id,
                'reference_number' => 'REF-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'amount' => rand(100, 3000) + (rand(0, 99) / 100),
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        echo "15 sample transactions seeded.\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
