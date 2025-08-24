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
            // Drop the existing 'card_brand' column
            $table->dropColumn('card_brand');
        });

        Schema::table('users', function (Blueprint $table) {
            // Recreate the 'card_brand' column as nullable
            $table->string('card_brand')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the nullable 'card_brand' column
            $table->dropColumn('card_brand');
        });

        Schema::table('users', function (Blueprint $table) {
            // Recreate the 'card_brand' column without nullable
            $table->string('card_brand');
        });
    }
};
