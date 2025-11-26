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
            $table->renameColumn('two_factor_secret', 'app_authentication_secret');
            $table->renameColumn('two_factor_recovery_codes', 'app_authentication_recovery_codes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('app_authentication_secret', 'two_factor_secret');
            $table->renameColumn('app_authentication_recovery_codes', 'two_factor_recovery_codes');
        });
    }
};
