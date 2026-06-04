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
        Schema::create('employee_health_checks', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            $table->char('employee_id', 36);

            $table->date('tanggal_test');

            $table->integer('umur')->nullable();

            $table->enum('jenis_kelamin', [
                'L',
                'P'
            ]);

            // Status Gizi
            $table->decimal('tinggi_badan', 5, 2);
            $table->decimal('berat_badan', 5, 2);

            $table->decimal('imt', 5, 2)->nullable();

            $table->enum('klasifikasi_gizi', [
                'SK', // Sangat Kurus
                'K',  // Kurus
                'N',  // Normal
                'G',  // Gemuk
                'OB'  // Obesitas
            ])->nullable();

            // Kebugaran Jasmani

            $table->string('metode')->nullable();

            $table->decimal('waktu_tempuh', 5, 2)->nullable();

            $table->integer('vo2_max')->nullable();

            $table->enum('hasil_kebugaran', [
                'KS',
                'K',
                'C',
                'B',
                'BS',
                'GGL'
            ])->nullable();

            // Program Latihan

            $table->string('frekuensi_latihan')->nullable();

            $table->string('denyut_nadi')->nullable();

            $table->string('lama_latihan')->nullable();

            $table->string('tipe_latihan')->nullable();

            $table->timestamps();

            $table->foreign('employee_id')
                ->references('id')
                ->on('employees')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_health_checks');
    }
};
