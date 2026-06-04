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
        Schema::create('employee_fitness_programs', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            $table->char('health_check_id', 36);

            $table->decimal('waktu_rockport', 5, 2);

            $table->integer('nadi');

            $table->decimal('vo2_max', 8, 2);

            $table->string('status');

            $table->string('zona_nadi');

            $table->string('frekuensi');

            $table->string('durasi');

            $table->string('tipe_latihan');

            $table->timestamps();

            $table->foreign('health_check_id')
                ->references('id')
                ->on('employee_health_checks')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_fitness_programs');
    }
};
