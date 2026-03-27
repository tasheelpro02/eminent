<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

try {
    if (Schema::hasTable('services')) {
        echo "Table 'services' already exists. Dropping it...\n";
        Schema::drop('services');
    }

    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('category');
        $table->string('name');
        $table->decimal('gov_fee', 10, 2)->default(0);
        $table->decimal('trans_fee', 10, 2)->default(0);
        $table->decimal('service_fee', 10, 2)->default(0);
        $table->decimal('other_charges', 10, 2)->default(0);
        $table->timestamps();
    });
    echo "Table 'services' created successfully!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
