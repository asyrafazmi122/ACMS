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
        // Change drug_name to optional if it wasn't already
        $table->string('drug_name')->nullable()->change();

        // Add new optional clinical fields
        $table->string('procedure')->nullable()->after('drug_name');
        $table->string('investigation')->nullable()->after('procedure');
        $table->string('referral')->nullable()->after('investigation');
        
        // Attachment and Print Toggles
        $table->string('attachment_path')->nullable()->after('referral');
        $table->boolean('generate_mc')->default(false)->after('attachment_path');
        $table->boolean('generate_receipt')->default(false)->after('generate_mc');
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
