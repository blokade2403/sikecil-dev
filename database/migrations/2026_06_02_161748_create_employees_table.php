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
        Schema::create('employees', function (Blueprint $table) {
            $table->char('id', 36)->primary();

            $table->char('user_id', 36)->nullable();

            $table->string('nip')->nullable();
            $table->string('nik')->nullable();

            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);

            $table->date('tanggal_lahir')->nullable();

            $table->char('unit_id', 36);
            $table->char('position_id', 36);

            $table->string('status_kepegawaian')->nullable();

            // Tetap
            // Kontrak
            // Magang
            // Outsourcing

            $table->date('tanggal_masuk')->nullable();

            $table->string('telepon')->nullable();
            $table->string('email')->nullable();

            $table->string('golongan_darah')->nullable();

            $table->string('agama')->nullable();

            $table->text('alamat')->nullable();

            $table->enum('status_aktif', [
                'Aktif',
                'Nonaktif'
            ])->default('Aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
