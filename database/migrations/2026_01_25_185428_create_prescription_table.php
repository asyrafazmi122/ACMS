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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            // Link to the patients table
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            
            // Clinical details
            $table->text('diagnosis_notes')->nullable(); 
            $table->string('drug_name');
            
            // THE MISSING COLUMN: Total price for the calculation
            $table->decimal('total_price', 10, 2)->default(0);

            // Flexible Payment Method 1
            $table->string('payment_type_1')->nullable(); 
            $table->decimal('amount_1', 10, 2)->default(0);

            // Flexible Payment Method 2
            $table->string('payment_type_2')->nullable();
            $table->decimal('amount_2', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};