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
        // Create a temporary table with the updated foreign key definition
        Schema::create('operation_reports_temp', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('doctor_id'); // Ensure the column exists with the proper type
            $table->foreign('doctor_id')->references('id')->on('doctors')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('report_details'); // Add other columns as needed
            $table->timestamps(); // Include timestamps if they exist in the original table
        });

        // Copy data from the old table to the new one
        DB::table('operation_reports')->orderBy('id')->chunk(100, function ($operationReports) {
            foreach ($operationReports as $report) {
                $reportData = (array) $report;
                unset($reportData['id']); // Avoid auto-increment ID collision
                DB::table('operation_reports_temp')->insert($reportData);
            }
        });

        // Drop the old table
        Schema::dropIfExists('operation_reports');

        // Rename the new table to the original name
        Schema::rename('operation_reports_temp', 'operation_reports');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback logic if necessary (optional)
        Schema::dropIfExists('operation_reports');
    }
};
