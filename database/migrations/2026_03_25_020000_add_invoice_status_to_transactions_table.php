<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('invoice_status')->default('open')->after('invoice_id');
        });

        // Initialize existing records
        DB::table('transactions')
            ->whereNotNull('invoice_id')
            ->update(['invoice_status' => 'invoiced']);
            
        DB::table('transactions')
            ->whereNull('invoice_id')
            ->update(['invoice_status' => 'open']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('invoice_status');
        });
    }
};
