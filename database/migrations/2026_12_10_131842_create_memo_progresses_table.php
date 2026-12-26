<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memo_progresses', function (Blueprint $table) {$table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();$table->string('bab_fokus')->nullable();
            $table->text('materi_dipelajari')->nullable();$table->text('tingkat_pemahaman')->nullable();
            $table->string('aktivitas_belajar')->nullable();$table->string('durasi_belajar')->nullable();
            $table->text('hasil_evaluasi')->nullable();$table->text('rekomendasi_belajar')->nullable();
            $table->json('riwayat_pembelajaran')->nullable();$table->integer('jumlah_pesan')->default(0);
            $table->integer('jumlah_pesan_siswa')->default(0);$table->integer('durasi_detik')->default(0);
            $table->timestamp('waktu_selesai')->nullable();$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memo_progresses');
    }
};