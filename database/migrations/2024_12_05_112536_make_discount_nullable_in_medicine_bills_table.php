<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('medicine_bills', function (Blueprint $table) {
            $table->float('discount')->nullable()->change();  // Make the discount column nullable
        });
    }
    
    public function down()
    {
        Schema::table('medicine_bills', function (Blueprint $table) {
            $table->float('discount')->nullable(false)->change();  // Revert it back to NOT NULL
        });
    }
    
};
