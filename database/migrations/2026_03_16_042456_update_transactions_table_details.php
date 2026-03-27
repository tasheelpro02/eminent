<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('company_name')->nullable();
            $table->string('employee_name')->nullable();
            
            // Revert changes if needed
            $table->unsignedBigInteger('user_id')->nullable()->change();
            
            // Drop unique from reference_number
            $table->dropUnique(['reference_number']);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('company_name');
            $table->dropColumn('employee_name');
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
            
            // Add back unique on reference_number, though it might fail if duplicates exist
            $table->unique('reference_number');
        });
    }
};
