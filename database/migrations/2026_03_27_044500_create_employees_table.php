<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('designation')->nullable();
            $table->decimal('salary', 15, 2)->default(0);
            $table->string('eid_number')->nullable();
            $table->text('address')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->longText('photo')->nullable(); // Base64 JPG
            $table->longText('passport_copy')->nullable(); // Base64
            $table->longText('eid_copy')->nullable(); // Base64
            $table->longText('mol_card')->nullable(); // Base64
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
