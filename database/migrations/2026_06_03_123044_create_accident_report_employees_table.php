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
        Schema::create('accident_report_employees', function (Blueprint $table) {
            $table->id();

            $table->char('accident_report_id', 36);
            $table->char('employee_id', 36);

            // Tingkat cedera per korban
            $table->enum('severity', ['ringan', 'berat', 'meninggal'])
                ->nullable();

            $table->text('injury_description')->nullable();

            $table->timestamps();

            $table->foreign('accident_report_id')
                ->references('id')
                ->on('accident_reports')
                ->onDelete('cascade');

            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accident_report_employees');
    }
};
