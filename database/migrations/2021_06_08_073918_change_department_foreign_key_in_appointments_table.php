<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create a temporary table with the new structure
        Schema::create('appointments_temp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id'); // Updated column type
            $table->foreign('department_id')->references('id')->on('doctor_departments')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->unsignedInteger('patient_id'); // Retain the previous `patient_id` definition
            $table->foreign('patient_id')->references('id')->on('patients')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->timestamps();
            // Add other columns as needed, matching the original table
        });

        // Copy data from the old table to the new one
        DB::table('appointments')->orderBy('id')->chunk(100, function ($appointments) {
            foreach ($appointments as $appointment) {
                $appointmentData = (array) $appointment;
                unset($appointmentData['id']); // Avoid auto-increment ID collision
                DB::table('appointments_temp')->insert($appointmentData);
            }
        });

        // Drop the old table
        Schema::dropIfExists('appointments');

        // Rename the new table to the original name
        Schema::rename('appointments_temp', 'appointments');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback logic if necessary (optional)
        Schema::dropIfExists('appointments');
    }
};
