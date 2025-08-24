<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Remove any existing foreign key constraints
        Schema::table('appointments', function (Blueprint $table) {
            $foreignKeys = $this->listTableForeignKeys('appointments');
            foreach ($foreignKeys as $key) {
                $table->dropForeign($key);
            }
        });

        // 2. Modify the patient_id column to ensure correct type
        Schema::table('appointments', function (Blueprint $table) {
            // First drop the column
            $table->dropColumn('patient_id');
        });

        Schema::table('appointments', function (Blueprint $table) {
            // Then recreate it with correct type
            $table->unsignedBigInteger('patient_id')->after('id');
        });

        // 3. Clean up any invalid references
        DB::statement('
            DELETE FROM appointments 
            WHERE patient_id NOT IN (SELECT id FROM patients)
        ');

        // 4. Add the foreign key constraint
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreign('patient_id')
                ->references('id')
                ->on('patients')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
        });
    }

    private function listTableForeignKeys($table)
    {
        $conn = Schema::getConnection()->getDoctrineSchemaManager();
        
        return array_map(function($key) {
            return $key->getName();
        }, $conn->listTableForeignKeys($table));
    }
};