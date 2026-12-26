<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memo_progresses', function (Blueprint $table) {
            if (!Schema::hasColumn('memo_progresses', 'skor_pemahaman_memo')) {
                $table->unsignedTinyInteger('skor_pemahaman_memo')->default(0)->after('materi_dipelajari');
            }
            if (!Schema::hasColumn('memo_progresses', 'skor_pemahaman_siswa')) {
                $table->unsignedTinyInteger('skor_pemahaman_siswa')->default(0)->after('skor_pemahaman_memo');
            }
            if (!Schema::hasColumn('memo_progresses', 'xp_didapat')) {
                $table->unsignedInteger('xp_didapat')->default(0)->after('skor_pemahaman_siswa');
            }
        });
    }

    public function down(): void
    {
        Schema::table('memo_progresses', function (Blueprint $table) {
            $table->dropColumn(['skor_pemahaman_memo', 'skor_pemahaman_siswa', 'xp_didapat']);
        });
    }
};