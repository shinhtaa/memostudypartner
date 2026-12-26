<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            $table->string('subbab', 10)->default('A')->after('materi_id');
            $table->enum('tipe_soal', ['utama', 'remedial'])->default('utama')->after('subbab');
        });
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            $table->dropColumn(['subbab', 'tipe_soal']);
        });
    }
};