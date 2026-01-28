<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();

            // Relasi ke users
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Data absensi
            $table->date('tanggal');
            $table->time('waktu_masuk')->nullable();
            $table->time('waktu_keluar')->nullable();

            // Status absensi
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alpha'])
                ->default('Hadir');

            // Keterangan tambahan (opsional)
            $table->text('keterangan')->nullable();

            // Lokasi / device (opsional, untuk pengembangan)
            $table->string('lokasi')->nullable();
            $table->string('device')->nullable();

            $table->timestamps();

            // Mencegah absensi ganda di tanggal yang sama
            $table->unique(['user_id', 'tanggal']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('absensis');
    }
};
