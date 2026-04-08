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
    Schema::create('visit_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained('patients');
        $table->foreignId('doctor_id')->nullable()->constrained('users'); // If seen by doctor
        $table->foreignId('nurse_id')->nullable()->constrained('users'); // Registered by nurse
        $table->date('visit_date');
        $table->time('visit_time');
        $table->enum('status', ['registered', 'with_doctor', 'completed', 'paid'])->default('registered');
        $table->text('notes')->nullable(); // Any additional notes
        $table->timestamps();
    });
}
};
