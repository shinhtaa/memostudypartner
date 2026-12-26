<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memo_sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('aktif'); // aktif | selesai
            $table->timestamp('mulai_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->unsignedInteger('durasi_detik')->default(0);
            $table->unsignedTinyInteger('skor_siswa')->default(0);
            $table->unsignedTinyInteger('skor_memo')->default(0);
            $table->unsignedInteger('xp')->default(0);
            $table->json('evaluasi')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('memo_pesans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memo_sesi_id')->constrained('memo_sesis')->cascadeOnDelete();
            $table->string('pengirim'); // siswa | memo
            $table->text('teks');
            $table->string('label_bab')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memo_pesans');
        Schema::dropIfExists('memo_sesis');
    }
};