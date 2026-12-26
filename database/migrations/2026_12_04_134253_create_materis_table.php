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
    Schema::create('materis', function (Blueprint $table) {
        $table->id();
        $table->integer('urutan_bab')->default(1);
        $table->string('judul_bab');
        $table->text('ringkasan');
        $table->longText('isi_materi');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
