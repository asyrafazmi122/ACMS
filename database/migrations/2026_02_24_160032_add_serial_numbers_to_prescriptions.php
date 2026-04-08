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
    Schema::table('prescriptions', function (Blueprint $table) {
        $table->string('mc_number')->nullable()->unique()->after('generate_mc');
        $table->string('receipt_number')->nullable()->unique()->after('generate_receipt');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            //
        });
    }
};
