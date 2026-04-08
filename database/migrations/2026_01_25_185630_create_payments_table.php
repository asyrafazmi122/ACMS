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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained('patients');
        $table->foreignId('visit_id')->nullable()->constrained('visit_records'); // Link to visit
        $table->decimal('cash_amount', 10, 2)->default(0);
        $table->decimal('panel_amount', 10, 2)->default(0);
        $table->decimal('online_amount', 10, 2)->default(0);
        $table->decimal('total_amount', 10, 2);
        $table->string('panel_name')->nullable(); // If panel payment used
        $table->text('notes')->nullable();
        $table->date('payment_date');
        $table->timestamps();
    });
}
};
