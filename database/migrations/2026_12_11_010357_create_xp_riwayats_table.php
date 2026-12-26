<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('sumber', 20);            // modul | kuis | remedial | memo | penyesuaian
            $table->unsignedBigInteger('materi_id')->nullable();
            $table->unsignedBigInteger('memo_sesi_id')->nullable();
            $table->integer('xp');
            $table->string('keterangan')->nullable();
            $table->string('kunci', 80);             // mencegah XP yang sama tercatat 2x
            $table->timestamps();

            $table->unique(['user_id', 'kunci']);
            $table->index(['user_id', 'created_at']);
        });

        $this->isiDariDataLama();
    }

    private function isiDariDataLama(): void
    {
        $judul = Schema::hasTable('materis')
            ? DB::table('materis')->pluck('judul_bab', 'id')
            : collect();
        $urutan = Schema::hasTable('materis')
            ? DB::table('materis')->pluck('urutan_bab', 'id')
            : collect();

        if (Schema::hasTable('progres_moduls')) {
            $adaSudahBaca = Schema::hasColumn('progres_moduls', 'sudah_baca');

            foreach (DB::table('progres_moduls')->get() as $r) {
                $waktu = $r->updated_at ?? $r->created_at ?? now();
                $namaBab = 'Bab ' . ($urutan[$r->materi_id] ?? $r->materi_id)
                    . (isset($judul[$r->materi_id]) ? ': ' . $judul[$r->materi_id] : '');

                if (($adaSudahBaca && !empty($r->sudah_baca)) || !empty($r->lulus)) {
                    DB::table('xp_riwayats')->insertOrIgnore([
                        'user_id' => $r->user_id,
                        'sumber' => 'modul',
                        'materi_id' => $r->materi_id,
                        'xp' => 20,
                        'keterangan' => 'Membaca modul ' . $namaBab,
                        'kunci' => 'modul:' . $r->materi_id,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }

                if (!empty($r->lulus)) {
                    DB::table('xp_riwayats')->insertOrIgnore([
                        'user_id' => $r->user_id,
                        'sumber' => 'kuis',
                        'materi_id' => $r->materi_id,
                        'xp' => 50,
                        'keterangan' => 'Lulus kuis ' . $namaBab,
                        'kunci' => 'kuis:' . $r->materi_id,
                        'created_at' => $waktu,
                        'updated_at' => $waktu,
                    ]);
                }
            }
        }

        if (Schema::hasTable('memo_sesis')) {
            $sesi = DB::table('memo_sesis')->where('status', 'selesai')->where('xp', '>', 0)->get();
            foreach ($sesi as $s) {
                $waktu = $s->selesai_at ?? $s->updated_at ?? now();
                DB::table('xp_riwayats')->insertOrIgnore([
                    'user_id' => $s->user_id,
                    'sumber' => 'memo',
                    'memo_sesi_id' => $s->id,
                    'xp' => (int) $s->xp,
                    'keterangan' => 'Sesi mengajar Memo',
                    'kunci' => 'memo:' . $s->id,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);
            }
        }

        // Selisih antara users.xp dan total riwayat (mis. XP lama tanpa sumber jelas)
        if (Schema::hasColumn('users', 'xp')) {
            foreach (DB::table('users')->get() as $u) {
                $total = (int) DB::table('xp_riwayats')->where('user_id', $u->id)->sum('xp');
                $selisih = (int) ($u->xp ?? 0) - $total;

                if ($selisih !== 0) {
                    DB::table('xp_riwayats')->insertOrIgnore([
                        'user_id' => $u->id,
                        'sumber' => 'penyesuaian',
                        'xp' => $selisih,
                        'keterangan' => 'XP sebelum fitur riwayat',
                        'kunci' => 'awal:' . $u->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_riwayats');
    }
};