<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Maps from full_name
            $table->string('ic_number')->unique(); // Maps from ic_no
            $table->string('employee_id')->nullable(); // Maps from employee_no
            $table->date('visit_date')->nullable();
            $table->string('payment_method')->nullable(); 
            $table->string('panel_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};