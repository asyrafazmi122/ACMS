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
        Schema::table('users', function (Blueprint $table) {
            // 1. Make email nullable so the database doesn't require it
            $table->string('email')->nullable()->change();

            // 2. Add Login ID (Staff ID) after the main ID column
            if (!Schema::hasColumn('users', 'login_id')) {
                $table->string('login_id')->unique()->after('id');
            }

            // 3. Add Role ID to handle Admin/Doctor/Nurse logic
            if (!Schema::hasColumn('users', 'role_id')) {
                $table->unsignedBigInteger('role_id')->nullable()->after('login_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert email to mandatory if migration is rolled back
            $table->string('email')->nullable(false)->change();
            
            // Remove the custom clinic columns
            $table->dropColumn(['login_id', 'role_id']);
        });
    }
};