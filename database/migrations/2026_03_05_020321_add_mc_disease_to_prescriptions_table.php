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
        // Adding the missing column after diagnosis_notes
        $table->string('mc_disease')->nullable()->after('diagnosis_notes');
    });
}

public function down(): void
{
    Schema::table('prescriptions', function (Blueprint $table) {
        $table->dropColumn('mc_disease');
    });
}
};
