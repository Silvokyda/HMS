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
            $table->float('net_amount')->nullable()->change();  // Make it nullable
        });
    }
    
    public function down()
    {
        Schema::table('medicine_bills', function (Blueprint $table) {
            $table->float('net_amount')->nullable(false)->change();  // Make it NOT NULL
        });
    }
    
};
