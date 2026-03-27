<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('company_en')->nullable();
            $table->string('company_ar')->nullable();
            $table->string('license_number')->nullable();
            $table->string('mohre_number')->nullable();
            $table->string('immigration_card_number')->nullable();
            $table->string('email')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('owner')->nullable();
            $table->string('eid_number')->nullable();
            $table->string('address')->nullable();
            $table->string('emirates')->nullable();
            $table->string('category')->nullable();
            $table->boolean('is_pro')->default(false);
            $table->json('attachments')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
