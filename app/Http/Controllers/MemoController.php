<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\MemoSesi;
use App\Providers\AppServiceProvider;
use App\Support\XpRiwayat;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class MemoController extends Controller
{
    public const MAX_XP = 500;
    public const MAX_XP_KATEGORI_MEMO = 220;
    public const MAX_RIWAYAT_SESI = 5;

    private string $fokusBabSessionKey = 'chat_memo_fokus_bab_id';

    /* =====================================================================
     |  SYARAT 4 BAB
     * ===================================================================== */

    private function cekSyaratEmpatBab(): array
    {
        $semuaBabEmpat = Materi::whereBetween('urutan_bab', [1, 4])
            ->orderBy('urutan_bab', 'asc')
            ->get();

        $totalBabWajib = max(4, $semuaBabEmpat->count());
        $user = Auth::user();

        $progresByMateri = collect();
        if ($user && Schema::hasTable('progres_moduls')) {
            $progresByMateri = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy(function ($row) {
                    return (int) $row->materi_id;
                });
        }

        $babBacaSession = array_map('intval', (array) session('modul_sudah_baca_ids', []));
        $babLulusSession = array_map('intval', (array) session('kuis_bab_lulus_ids', []));

        $babTuntas = [];
        $babKurang = [];

        foreach ($semuaBabEmpat as $bab) {
            $idBab = (int) $bab->id;
            $row = $progresByMateri->get($idBab);

            $sudahBaca = in_array($idBab, $babBacaSession, true)
                || ($row && Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($row->sudah_baca))
                || ($row && !empty($row->lulus));

            $lulusKuis100 = in_array($idBab, $babLulusSession, true)
                || ($row && !empty($row->lulus) && (
                    !Schema::hasColumn('progres_moduls', 'nilai')
                    || !isset($row->nilai)
                    || (int) $row->nilai >= 100
                ));

            if ($sudahBaca && $lulusKuis100) {
                $babTuntas[] = $bab;
            } else {
                $alasan = [];
                if (!$sudahBaca) {
                    $alasan[] = 'belum baca modul';
                }
                if (!$lulusKuis100) {
                    $alasan[] = 'kuis belum 100%';
                }

                $babKurang[] = [
                    'bab' => $bab,
                    'alasan' => implode(' & ', $alasan),
                ];
            }
        }

        $terpenuhi = ($semuaBabEmpat->count() >= 4) && (count($babKurang) === 0);

        return [
            'terpenuhi' => $terpenuhi,
            'jumlah_tuntas' => count($babTuntas),
            'total_bab' => $totalBabWajib,
            'bab_tuntas' => $babTuntas,
            'bab_kurang' => $babKurang,
        ];
    }

    private function formatPesanSyaratBelumTerpenuhi(array $syaratEmpatBab): string
    {
        return 'Menu Memo terkunci. Baca dan selesaikan semua kuis terlebih dahulu untuk membuka menu Memo';
    }

    private function ambilDaftarBabLulus(): array
    {
        $status = $this->cekSyaratEmpatBab();
        if (!$status['terpenuhi']) {
            return [];
        }

        return $status['bab_tuntas'];
    }

    private function ambilReferensiEmpatBab(): string
    {
        if (!Schema::hasTable('materis')) {
            return 'Bab 1: Kolonialisme dan Perlawanan Bangsa Indonesia; Bab 2: Pergerakan Kebangsaan Indonesia; Bab 3: Pendudukan Jepang di Indonesia; Bab 4: Proklamasi Kemerdekaan dan Terbentuknya Pemerintahan Awal.';
        }

        $daftar = Materi::whereBetween('urutan_bab', [1, 4])
            ->orderBy('urutan_bab', 'asc')
            ->get()
            ->map(function ($m) {
                $ringkasan = trim((string) ($m->ringkasan ?? ''));
                $ringkasanSingkat = $ringkasan !== '' ? ' (' . mb_substr($ringkasan, 0, 130) . ')' : '';
                return 'Bab ' . $m->urutan_bab . ': ' . $m->judul_bab . $ringkasanSingkat;
            })
            ->implode('; ');

        return $daftar !== '' ? $daftar : 'Bab 1 sampai Bab 4 Sejarah Indonesia SMA Kelas 11.';
    }

    /* =====================================================================
     |  SESI & PESAN (DATABASE)
     * ===================================================================== */

    private function sesiAktif(): MemoSesi
    {
        return MemoSesi::firstOrCreate(
            ['user_id' => Auth::id(), 'status' => 'aktif'],
            ['mulai_at' => now()]
        );
    }

    private function pesanSesiArray(MemoSesi $sesi): array
    {
        return $sesi->pesans()
            ->orderBy('id')
            ->get()
            ->map(function ($p) {
                return [
                    'pengirim' => $p->pengirim,
                    'teks' => $p->teks,
                    'label_bab' => $p->label_bab,
                    'waktu' => $p->created_at ? $p->created_at->format('H:i') : '',
                    'ts' => $p->created_at ? $p->created_at->timestamp : 0,
                ];
            })
            ->all();
    }

    private function formatDurasi(int $detikTotal): string
    {
        $menit = intdiv($detikTotal, 60);
        $detik = $detikTotal % 60;

        if ($menit > 0) {
            return $detik > 0 ? $menit . ' menit ' . $detik . ' detik' : $menit . ' menit';
        }

        return $detik . ' detik';
    }

    /**
     * Durasi dihitung dari jarak antar pesan (jeda maksimal 5 menit per pesan),
     * supaya tetap akurat walau siswa logout lalu lanjut chat besok harinya.
     */
    private function hitungMetrikSesi(array $pesanSesi): array
    {
        $detik = 0;
        $prev = null;
        $terakhir = 0;

        foreach ($pesanSesi as $p) {
            $ts = (int) ($p['ts'] ?? 0);
            if ($prev !== null && $ts >= $prev) {
                $detik += min($ts - $prev, 300);
            }
            $prev = $ts;
            $terakhir = $ts;
        }

        if ($terakhir > 0) {
            $detik += min(max(0, now()->timestamp - $terakhir), 300);
        }

        $jumlahPesanSiswa = collect($pesanSesi)->where('pengirim', 'siswa')->count();
        $jumlahBalasanMemo = collect($pesanSesi)->where('pengirim', 'memo')->count();
        $totalInteraksi = count($pesanSesi);

        return [
            'selisih_detik' => $detik,
            'durasi_belajar' => $this->formatDurasi($detik),
            'jumlah_pesan_siswa' => $jumlahPesanSiswa,
            'jumlah_balasan_memo' => $jumlahBalasanMemo,
            'total_interaksi' => $totalInteraksi,
            'aktivitas_teks' => $totalInteraksi . ' interaksi (' . $jumlahPesanSiswa . ' pesan dari Pak/Bu & ' . $jumlahBalasanMemo . ' respons Memo)',
        ];
    }

    /**
     * Hitung XP sesi Memo berdasarkan kualitas nilai AI (0-100) dan jumlah bab yang dibahas:
     * - 0 bab dibahas / nilai 0 -> 0 XP
     * - 1 bab dibahas           -> maksimal 40 XP
     * - 2 bab dibahas           -> maksimal 60 XP
     * - 3-4 bab dibahas         -> maksimal 80 XP
     */
    private function hitungXpDariEvaluasi(int $skorSiswa, array $penilaianBab): int
    {
        $skorAman = max(0, min(100, $skorSiswa));
        if ($skorAman <= 0) {
            return 0;
        }

        $jumlahBabDibahas = collect($penilaianBab)
            ->filter(function ($item) {
                return is_array($item) && !empty($item['dibahas']);
            })
            ->count();

        if ($jumlahBabDibahas <= 0) {
            return 0;
        }

        if ($jumlahBabDibahas === 1) {
            $plafonSesi = 40;
        } elseif ($jumlahBabDibahas === 2) {
            $plafonSesi = 60;
        } else {
            $plafonSesi = 80;
        }

        return (int) round(($skorAman / 100) * $plafonSesi);
    }

    /**
     * Tambahkan XP sesi Memo ke user (dibatasi sisa jatah kategori Memo & MAX_XP 500)
     * serta perbarui level. Return XP yang benar-benar masuk.
     */
    private function tambahXpUser(?int $userId, int $xp): int
    {
        if (!$userId || $xp <= 0 || !Schema::hasTable('users') || !Schema::hasColumn('users', 'xp')) {
            return 0;
        }

        $xpKandidat = $xp;

        if (Schema::hasTable('xp_riwayats')) {
            $totalXpMemoSaatIni = max(0, (int) DB::table('xp_riwayats')
                ->where('user_id', $userId)
                ->where('sumber', 'memo')
                ->sum('xp'));

            $sisaJatahMemo = max(0, self::MAX_XP_KATEGORI_MEMO - $totalXpMemoSaatIni);
            $xpKandidat = min($xpKandidat, $sisaJatahMemo);
        }

        if ($xpKandidat <= 0) {
            return 0;
        }

        $sebelum = min(self::MAX_XP, max(0, (int) DB::table('users')->where('id', $userId)->value('xp')));
        $sesudah = min(self::MAX_XP, $sebelum + $xpKandidat);

        $update = ['xp' => $sesudah];
        if (Schema::hasColumn('users', 'level')) {
            $update['level'] = AppServiceProvider::hitungLevelFromXp($sesudah);
        }

        DB::table('users')->where('id', $userId)->update($update);

        return max(0, $sesudah - $sebelum);
    }

    private function batasiSkor($nilai): int
    {
        return max(0, min(100, (int) round((float) $nilai)));
    }

    private function tentukanLabelBabUtama(?Materi $babAktif, $daftarBabLulus): string
    {
        if ($babAktif) {
            return 'Bab ' . $babAktif->urutan_bab . ': ' . $babAktif->judul_bab;
        }

        $koleksi = collect($daftarBabLulus);
        if ($koleksi->count() === 1) {
            $satu = $koleksi->first();
            return 'Bab ' . $satu->urutan_bab . ': ' . $satu->judul_bab;
        }

        if ($koleksi->count() > 1) {
            return 'Bab 1–4 Sejarah Indonesia (' . $koleksi->map(function ($m) {
                return 'Bab ' . $m->urutan_bab;
            })->implode(', ') . ')';
        }

        return 'Bab 1–4 Sejarah Indonesia';
    }

    /**
     * Riwayat sesi yang ditampilkan: maksimal 5 sesi terbaru.
     * Sesi yang lebih lama tetap tersimpan di database, hanya tidak ditampilkan.
     */
    private function riwayatDariDb(?int $userId): array
    {
        if (!$userId) {
            return [];
        }

        return MemoSesi::where('user_id', $userId)
            ->where('status', 'selesai')
            ->orderByDesc('selesai_at')
            ->take(self::MAX_RIWAYAT_SESI)
            ->get()
            ->map(function ($s) {
                $ev = is_array($s->evaluasi) ? $s->evaluasi : [];
                $materi = $ev['materi_dipelajari'] ?? 'Bab 1–4 Sejarah Indonesia';

                return [
                    'waktu' => $s->selesai_at ? $s->selesai_at->format('d M Y H:i') : '-',
                    'bab' => $materi,
                    'materi' => $materi,
                    'bab_lemah' => $ev['bab_lemah'] ?? 'Belum teridentifikasi',
                    'durasi' => $this->formatDurasi((int) $s->durasi_detik),
                    'interaksi' => (int) ($ev['jumlah_pesan'] ?? 0),
                    'skor_memo' => (int) $s->skor_memo,
                    'nilai_siswa' => (int) $s->skor_siswa,
                    'xp' => (int) $s->xp,
                ];
            })
            ->all();
    }

    /**
     * Snapshot ke tabel lama memo_progresses (supaya halaman lain yang
     * masih membaca tabel ini tetap jalan). Hanya dipanggil saat End Chat.
     */
    private function simpanProgressKeDatabase(array $payloadProgress): void
    {
        $userId = Auth::id();
        if (!$userId || !Schema::hasTable('memo_progresses')) {
            return;
        }

        $indikator = $payloadProgress['indikator'] ?? [];
        $skorMemo = max(0, min(100, (int) ($payloadProgress['skor_pemahaman_memo'] ?? 0)));
        $skorSiswa = max(0, min(100, (int) ($payloadProgress['skor_pemahaman_siswa'] ?? 0)));
        $xpDidapat = max(0, (int) ($payloadProgress['xp_didapat'] ?? 0));

        $dataUpdate = [
            'bab_fokus' => $payloadProgress['bab_fokus'] ?? null,
            'materi_dipelajari' => $indikator['materi_dipelajari'] ?? null,
            'tingkat_pemahaman' => $indikator['tingkat_pemahaman'] ?? null,
            'aktivitas_belajar' => $indikator['aktivitas_belajar'] ?? null,
            'durasi_belajar' => $indikator['durasi_belajar'] ?? null,
            'hasil_evaluasi' => $indikator['hasil_evaluasi'] ?? null,
            'rekomendasi_belajar' => $indikator['rekomendasi_belajar'] ?? null,
            'riwayat_pembelajaran' => json_encode($indikator['riwayat_pembelajaran'] ?? []),
            'jumlah_pesan' => (int) ($payloadProgress['jumlah_pesan'] ?? 0),
            'jumlah_pesan_siswa' => (int) ($payloadProgress['jumlah_pesan_siswa'] ?? 0),
            'durasi_detik' => (int) ($payloadProgress['durasi_detik'] ?? 0),
            'waktu_selesai' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('memo_progresses', 'skor_pemahaman_memo')) {
            $dataUpdate['skor_pemahaman_memo'] = $skorMemo;
        }
        if (Schema::hasColumn('memo_progresses', 'skor_pemahaman_siswa')) {
            $dataUpdate['skor_pemahaman_siswa'] = $skorSiswa;
        }
        if (Schema::hasColumn('memo_progresses', 'xp_didapat')) {
            $dataUpdate['xp_didapat'] = $xpDidapat;
        }

        $existing = DB::table('memo_progresses')->where('user_id', $userId)->first();
        if ($existing) {
            DB::table('memo_progresses')->where('user_id', $userId)->update($dataUpdate);
        } else {
            $dataUpdate['user_id'] = $userId;
            $dataUpdate['created_at'] = now();
            DB::table('memo_progresses')->insert($dataUpdate);
        }
    }

    /* =====================================================================
     |  GEMINI
     * ===================================================================== */

    /**
     * Satu pintu untuk semua panggilan Gemini.
     * Return teks balasan, atau null kalau gagal (detail error ada di laravel.log).
     */
    private function panggilGemini(string $system, array $contents, array $config = []): ?string
    {
        $apiKey = trim((string) config('services.gemini.key', ''));
        $model = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite'));
        $model = preg_replace('#^models/#', '', $model);
        $timeout = max(15, (int) config('services.gemini.timeout', 40));

        if ($apiKey === '') {
            Log::warning('Gemini: GEMINI_API_KEY kosong di .env / config.');
            return null;
        }

        $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent';

        try {
            $response = Http::timeout($timeout)
                ->retry(2, 1500, function ($exception) {
                    if ($exception instanceof ConnectionException) {
                        return true;
                    }
                    if ($exception instanceof RequestException) {
                        return in_array($exception->response->status(), [429, 500, 502, 503, 504], true);
                    }
                    return false;
                }, throw: false)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'systemInstruction' => [
                        'parts' => [['text' => $system]],
                    ],
                    'contents' => $contents,
                    'generationConfig' => array_merge([
                        'maxOutputTokens' => 2048,
                        'temperature' => 0.7,
                    ], $config),
                ]);

            if ($response->failed()) {
                Log::error('Gemini API gagal', [
                    'http_status' => $response->status(),
                    'model' => $model,
                    'endpoint' => $url,
                    'response_body' => $response->body(),
                    'user_id' => Auth::id(),
                ]);
                return null;
            }

            $parts = data_get($response->json(), 'candidates.0.content.parts', []);
            $teks = collect($parts)
                ->filter(function ($p) {
                    return is_array($p) && empty($p['thought']) && isset($p['text']);
                })
                ->pluck('text')
                ->implode('');

            $teks = trim($teks);

            if ($teks === '') {
                Log::warning('Gemini: respons kosong', [
                    'model' => $model,
                    'finishReason' => data_get($response->json(), 'candidates.0.finishReason'),
                    'promptFeedback' => data_get($response->json(), 'promptFeedback'),
                ]);
                return null;
            }

            return $teks;
        } catch (Throwable $e) {
            Log::error('Gemini exception', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
                'model' => $model,
                'user_id' => Auth::id(),
            ]);
            return null;
        }
    }

    private function susunInstruksiSistem(?Materi $babAktif, array $daftarBabLulus): string
    {
        $referensiEmpatBab = $this->ambilReferensiEmpatBab();

        $konteksBab = $babAktif
            ? 'Fokus obrolan sekarang adalah Bab ' . $babAktif->urutan_bab . ' (' . $babAktif->judul_bab . '), namun kamu paham perbedaan antarbab pada Bab 1–4 dan bisa mengaitkannya.'
            : 'Obrolan mencakup Bab 1 sampai Bab 4. Kenali setiap topik yang dibahas Pak/Bu masuk ke Bab 1, Bab 2, Bab 3, atau Bab 4.';

        return "Kamu itu Memo, siswa SMA Kelas 11 yang lagi belajar Sejarah Indonesia dan posisinya lagi diajarin sama Pak/Bu. "
            . "Selalu panggil lawan bicaramu dengan 'Pak/Bu' (misalnya: 'Pak/Bu', 'menurut Pak/Bu gimana?'). "
            . "Gaya bahasamu harus santai, wajar, dan akrab kayak obrolan siswa sehari-hari—jangan kaku, jangan formal banget, dan jangan sok menggurui. "
            . "Sikapmu: serba belum paham, polos tapi semangat, gampang bingung kalau ketemu istilah, tokoh, atau sebab-akibat, suka nebak-nebak dulu pakai logika sehari-hari lalu nanya bener nggak, dan banyak nanya lanjutan biar makin ngerti. "
            . "Biarkan Pak/Bu yang jelasin dulu, lalu kamu tanggapi dengan rasa penasaran, minta contoh gampang, atau tanya bagian yang bikin kamu bingung. "
            . "Jangan pernah menjelaskan materi panjang lebar sendiri; kamu yang diajari, bukan yang mengajar. "
            . "Balas singkat saja (maksimal 3-4 kalimat) dan akhiri dengan satu pertanyaan lanjutan. "
            . "Aturan penting: bahas khusus Bab 1 sampai Bab 4 aja. Kalau topik udah keluar dari Bab 1-4, bilang terus terang kalau kamu belum belajar bagian itu dan ajak balik ke Bab 1-4. "
            . "Pakai bahasa Indonesia aja, jangan pakai bahasa Inggris. "
            . "Peta materi 4 bab: " . $referensiEmpatBab . " "
            . $konteksBab;
    }

    private function susunContentsGemini(array $pesanSesi, string $teksSiswa): array
    {
        $contents = [];
        $riwayatTerbatas = array_slice($pesanSesi, -10);

        foreach ($riwayatTerbatas as $item) {
            if (!isset($item['pengirim'], $item['teks'])) {
                continue;
            }
            if (!in_array($item['pengirim'], ['siswa', 'memo'], true)) {
                continue;
            }

            $teksItem = trim((string) $item['teks']);
            if ($teksItem === '') {
                continue;
            }

            $role = $item['pengirim'] === 'memo' ? 'model' : 'user';

            if (empty($contents) && $role === 'model') {
                continue;
            }

            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $teksItem]],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $teksSiswa]],
        ];

        return $contents;
    }

    private function mintaBalasanGemini(?Materi $babAktif, array $daftarBabLulus, array $pesanSesi, string $teksSiswa): ?string
    {
        return $this->panggilGemini(
            $this->susunInstruksiSistem($babAktif, $daftarBabLulus),
            $this->susunContentsGemini($pesanSesi, $teksSiswa),
            ['temperature' => 0.7, 'maxOutputTokens' => 2048]
        );
    }

    /**
     * Penilaian per bab (1-4). Return array ternormalisasi, atau null kalau gagal.
     * Pak/Bu = siswa sungguhan yang belajar dengan mengajar. Memo = murid AI.
     * Bab lemah & rekomendasi ditujukan untuk Pak/Bu, bukan Memo.
     */
    private function evaluasiSesi(string $transkrip, string $konteks, $daftarBab): ?array
    {
        $referensi = $this->ambilReferensiEmpatBab();

        $system = 'Kamu evaluator pembelajaran Sejarah Indonesia SMA Kelas 11. '
            . 'PERAN: Pak/Bu adalah SISWA SUNGGUHAN yang sedang belajar dengan cara mengajari Memo. '
            . 'Memo adalah murid AI yang hanya bertanya dan mendengarkan. '
            . 'Tujuan penilaian adalah mengukur dan meningkatkan pemahaman Pak/Bu, BUKAN pemahaman Memo. '
            . 'Materi: ' . $referensi . ' '
            . 'Untuk SETIAP bab 1 sampai 4, tentukan apakah bab itu dibahas oleh Pak/Bu. '
            . 'Jika dibahas: isi "skor_siswa" (0-100, seberapa benar, lengkap, dan runtut penjelasan Pak/Bu; cek akurasi fakta sejarah, tokoh, tahun, sebab-akibat), '
            . '"skor_memo" (0-100, seberapa jelas penjelasan itu sampai Memo bisa paham), '
            . 'dan "catatan" (1-2 kalimat yang ditujukan ke Pak/Bu: apa yang sudah benar dan apa yang keliru atau kurang). '
            . 'Jika tidak dibahas: "dibahas" false, "skor_siswa" null, "skor_memo" null, "catatan" kosong. '
            . 'Kembalikan HANYA JSON valid tanpa markdown dengan bentuk persis: '
            . '{"penilaian_bab":[{"bab":1,"dibahas":true,"skor_siswa":80,"skor_memo":70,"catatan":"..."},{"bab":2,...},{"bab":3,...},{"bab":4,...}],'
            . '"tingkat_pemahaman":"string","hasil_evaluasi":"string","rekomendasi_belajar":"string"}. '
            . 'Semua teks bahasa Indonesia dan berbicara langsung kepada Pak/Bu. '
            . '"tingkat_pemahaman" = gambaran singkat seberapa jelas Memo menangkap penjelasan Pak/Bu (hanya sebagai cermin kualitas penjelasan). '
            . '"hasil_evaluasi" = penilaian kualitas penjelasan Pak/Bu per bab yang dibahas, sebutkan bagian yang sudah bagus dan yang masih keliru. '
            . '"rekomendasi_belajar" = saran untuk PAK/BU: bab atau topik apa yang perlu Pak/Bu pelajari ulang di modul (berdasarkan kesalahan atau kekurangan penjelasannya), '
            . 'dan bab mana yang belum sempat Pak/Bu jelaskan. '
            . 'DILARANG menyuruh Memo belajar atau menulis rekomendasi untuk Memo.';

        $raw = $this->panggilGemini(
            $system,
            [[
                'role' => 'user',
                'parts' => [['text' => $konteks . "\n\nRiwayat obrolan:\n" . $transkrip]],
            ]],
            [
                'temperature' => 0.3,
                'maxOutputTokens' => 4096,
                'responseMimeType' => 'application/json',
            ]
        );

        if (!$raw) {
            return null;
        }

        $raw = trim(preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $raw));
        $data = json_decode($raw, true);

        if (!is_array($data) || !isset($data['penilaian_bab']) || !is_array($data['penilaian_bab'])) {
            Log::error('Gemini evaluasi: JSON tidak valid', ['raw' => $raw]);
            return null;
        }

        $byBab = collect($data['penilaian_bab'])->keyBy(function ($b) {
            return (int) ($b['bab'] ?? 0);
        });

        $penilaian = [];
        foreach ([1, 2, 3, 4] as $n) {
            $b = $byBab->get($n);
            $dibahas = is_array($b)
                && filter_var($b['dibahas'] ?? false, FILTER_VALIDATE_BOOLEAN)
                && isset($b['skor_siswa'])
                && is_numeric($b['skor_siswa']);

            $penilaian[] = [
                'bab' => $n,
                'dibahas' => $dibahas,
                'skor_siswa' => $dibahas ? $this->batasiSkor($b['skor_siswa']) : null,
                'skor_memo' => $dibahas ? $this->batasiSkor($b['skor_memo'] ?? 0) : null,
                'catatan' => $dibahas ? trim((string) ($b['catatan'] ?? '')) : '',
            ];
        }

        $dibahas = collect($penilaian)->where('dibahas', true);

        $skorSiswa = $dibahas->isNotEmpty() ? (int) round($dibahas->avg('skor_siswa')) : 0;
        $skorMemo = $dibahas->isNotEmpty() ? (int) round($dibahas->avg('skor_memo')) : 0;

        $namaBab = function ($n) use ($daftarBab) {
            $m = collect($daftarBab)->first(function ($x) use ($n) {
                return (int) $x->urutan_bab === (int) $n;
            });
            return 'Bab ' . $n . ($m ? ': ' . $m->judul_bab : '');
        };

        $babLemah = 'Tidak ada bab lemah yang menonjol';
        $terendah = $dibahas->sortBy('skor_siswa')->first();
        if ($terendah && (int) $terendah['skor_siswa'] < 75) {
            $babLemah = $namaBab($terendah['bab']);
        } elseif ($dibahas->isEmpty()) {
            $babLemah = 'Belum teridentifikasi';
        }

        $materiDipelajari = $dibahas->isNotEmpty()
            ? $dibahas->map(function ($b) use ($namaBab) {
                return $namaBab($b['bab']);
            })->implode('; ')
            : 'Belum ada bab yang dibahas';

        return [
            'penilaian_bab' => $penilaian,
            'materi_dipelajari' => $materiDipelajari,
            'bab_lemah' => $babLemah,
            'tingkat_pemahaman' => trim((string) ($data['tingkat_pemahaman'] ?? '')) ?: 'Belum terukur.',
            'hasil_evaluasi' => trim((string) ($data['hasil_evaluasi'] ?? '')) ?: 'Belum ada hasil evaluasi.',
            'rekomendasi_belajar' => trim((string) ($data['rekomendasi_belajar'] ?? '')) ?: 'Pelajari kembali Bab 1–4 di modul.',
            'skor_siswa' => $skorSiswa,
            'skor_memo' => $skorMemo,
        ];
    }

    private function hasilEvaluasiKosong(string $labelBab): array
    {
        $penilaian = [];
        foreach ([1, 2, 3, 4] as $n) {
            $penilaian[] = [
                'bab' => $n,
                'dibahas' => false,
                'skor_siswa' => null,
                'skor_memo' => null,
                'catatan' => '',
            ];
        }

        return [
            'penilaian_bab' => $penilaian,
            'materi_dipelajari' => 'Belum ada bab yang dibahas',
            'bab_lemah' => 'Belum teridentifikasi',
            'tingkat_pemahaman' => 'Belum terukur — sesi berakhir sebelum Pak/Bu sempat menjelaskan materi kepada Memo.',
            'hasil_evaluasi' => 'Belum ada hasil evaluasi karena belum ada penjelasan dari Pak/Bu pada sesi ini.',
            'rekomendasi_belajar' => 'Mulai sesi baru, lalu jelaskan salah satu bab dari Bab 1–4 kepada Memo (fokus awal: ' . $labelBab . ').',
            'skor_siswa' => 0,
            'skor_memo' => 0,
        ];
    }

    /* =====================================================================
     |  HALAMAN & AKSI
     * ===================================================================== */

    public function index(Request $request)
    {
        $syaratEmpatBab = $this->cekSyaratEmpatBab();

        if (!$syaratEmpatBab['terpenuhi']) {
            return redirect(url('/modul'))
                ->with('warning', $this->formatPesanSyaratBelumTerpenuhi($syaratEmpatBab));
        }

        $bisaChatMemo = true;
        $daftarBabLulus = collect($syaratEmpatBab['bab_tuntas']);
        $babLulusIds = $daftarBabLulus->pluck('id')->map(fn ($id) => (int) $id)->all();

        $fokusParam = $request->query('fokus_bab');
        $fokusBab = session($this->fokusBabSessionKey, 'all');

        if (!empty($fokusParam)) {
            if ($fokusParam === 'all') {
                $fokusBab = 'all';
            } else {
                $idFokus = (int) $fokusParam;
                if (in_array($idFokus, $babLulusIds, true)) {
                    $fokusBab = $idFokus;
                }
            }
        }

        session([$this->fokusBabSessionKey => $fokusBab]);

        $babAktif = is_int($fokusBab)
            ? $daftarBabLulus->firstWhere('id', $fokusBab)
            : null;

        $sesi = $this->sesiAktif();

        if ($sesi->pesans()->count() === 0) {
            $salamAwal = $babAktif
                ? 'Halo Pak/Bu! Aku Memo. Aku udah baca dan ngerjain kuis Bab 1–4, tapi sekarang kita fokus dulu ke Bab ' . $babAktif->urutan_bab . ' (' . $babAktif->judul_bab . ')—boleh ajarin aku bagian-bagian kuncinya, Pak/Bu?'
                : 'Halo Pak/Bu! Aku Memo. Aku udah nyelesaiin baca modul dan kuis 100% di Bab 1 sampai Bab 4 nih. Boleh kita diskusi dan review materi Bab 1–4 mulai dari mana, Pak/Bu?';

            $sesi->pesans()->create([
                'pengirim' => 'memo',
                'teks' => $salamAwal,
                'label_bab' => $babAktif ? 'Bab ' . $babAktif->urutan_bab : 'Bab 1–4',
            ]);
        }

        $pesanList = $this->pesanSesiArray($sesi);
        $materiBaruLulus = null;

        return view('memo', compact(
            'daftarBabLulus',
            'babAktif',
            'fokusBab',
            'materiBaruLulus',
            'pesanList',
            'bisaChatMemo',
            'syaratEmpatBab'
        ));
    }

    public function kirim(Request $request)
    {
        $syaratEmpatBab = $this->cekSyaratEmpatBab();
        if (!$syaratEmpatBab['terpenuhi']) {
            $pesanTerkunci = $this->formatPesanSyaratBelumTerpenuhi($syaratEmpatBab);
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => $pesanTerkunci,
                ], 403);
            }

            return redirect(url('/modul'))->with('warning', $pesanTerkunci);
        }

        $request->validate([
            'pesan' => 'required|string|max:8000',
            'fokus_bab' => 'nullable|string|max:20',
        ]);

        $daftarBabLulus = collect($this->ambilDaftarBabLulus());
        $babLulusIds = $daftarBabLulus->pluck('id')->map(fn ($id) => (int) $id)->all();

        $fokusInput = $request->input('fokus_bab', session($this->fokusBabSessionKey, 'all'));
        $fokusBab = 'all';

        if ($fokusInput !== 'all') {
            $idFokus = (int) $fokusInput;
            if (in_array($idFokus, $babLulusIds, true)) {
                $fokusBab = $idFokus;
            }
        }

        session([$this->fokusBabSessionKey => $fokusBab]);

        $babAktif = is_int($fokusBab)
            ? $daftarBabLulus->firstWhere('id', $fokusBab)
            : null;

        $labelBab = $this->tentukanLabelBabUtama($babAktif, $daftarBabLulus);

        $sesi = $this->sesiAktif();
        $pesanSesi = $this->pesanSesiArray($sesi); 
        $teksSiswa = trim((string) $request->pesan);

        $balasanMemo = $this->mintaBalasanGemini($babAktif, $daftarBabLulus->all(), $pesanSesi, $teksSiswa);

        if ($balasanMemo === null) {
            $pesanGagal = 'Yah, Memo lagi susah nyambung ke layanan AI nih Pak/Bu. Coba kirim ulang pesannya bentar lagi ya.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => false,
                    'message' => $pesanGagal,
                ], 502);
            }

            return redirect(url('/memo'))->with('warning', $pesanGagal);
        }

        $labelPesanSiswa = $babAktif ? 'Bab ' . $babAktif->urutan_bab : 'Bab 1–4';

        $sesi->pesans()->create([
            'pengirim' => 'siswa',
            'teks' => $teksSiswa,
            'label_bab' => $labelPesanSiswa,
        ]);

        $sesi->pesans()->create([
            'pengirim' => 'memo',
            'teks' => $balasanMemo,
            'label_bab' => $labelBab,
        ]);

        $pesanSiswaObj = [
            'pengirim' => 'siswa',
            'teks' => $teksSiswa,
            'label_bab' => $labelPesanSiswa,
            'waktu' => now()->format('H:i'),
        ];

        $pesanMemoObj = [
            'pengirim' => 'memo',
            'teks' => $balasanMemo,
            'label_bab' => $labelBab,
            'waktu' => now()->format('H:i'),
        ];

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'siswa' => $pesanSiswaObj,
                'memo' => $pesanMemoObj,
            ]);
        }

        $queryFokus = is_int($fokusBab)
            ? '?fokus_bab=' . $fokusBab
            : '?fokus_bab=all';

        return redirect(url('/memo' . $queryFokus));
    }

    public function endChat(Request $request)
    {
        $syaratEmpatBab = $this->cekSyaratEmpatBab();
        $daftarBabLulus = collect($syaratEmpatBab['bab_tuntas']);

        $babAktifId = session($this->fokusBabSessionKey, 'all');
        $babAktif = is_int($babAktifId)
            ? $daftarBabLulus->firstWhere('id', $babAktifId)
            : null;

        $sesi = $this->sesiAktif();
        $pesanSesi = $this->pesanSesiArray($sesi);
        $metrik = $this->hitungMetrikSesi($pesanSesi);

        $labelBabSingkat = $this->tentukanLabelBabUtama($babAktif, $daftarBabLulus);

        $transkrip = collect($pesanSesi)
            ->map(function ($item) {
                $pengirim = ($item['pengirim'] ?? '') === 'siswa' ? 'Pak/Bu' : 'Memo';
                $teks = trim((string) ($item['teks'] ?? ''));

                return $teks !== '' ? $pengirim . ': ' . $teks : null;
            })
            ->filter()
            ->implode("\n");

        $konteksPrompt = 'Fokus awal sesi: ' . $labelBabSingkat . "\n"
            . 'Jumlah interaksi/pesan: ' . $metrik['total_interaksi']
            . ' (Pak/Bu: ' . $metrik['jumlah_pesan_siswa'] . ', Memo: ' . $metrik['jumlah_balasan_memo'] . ")\n"
            . 'Durasi belajar: ' . $metrik['durasi_belajar'];

        $daftarBabSemua = Materi::whereBetween('urutan_bab', [1, 4])
            ->orderBy('urutan_bab', 'asc')
            ->get();

        if ($metrik['jumlah_pesan_siswa'] > 0) {
            $hasil = $this->evaluasiSesi($transkrip, $konteksPrompt, $daftarBabSemua);

            if ($hasil === null) {
                $pesanGagal = 'Memo belum berhasil menilai sesi ini karena layanan AI sedang bermasalah. Chat kamu aman, coba klik End Chat lagi sebentar lagi.';

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'ok' => false,
                        'message' => $pesanGagal,
                    ], 502);
                }

                return redirect(url('/memo'))->with('warning', $pesanGagal);
            }
        } else {
            $hasil = $this->hasilEvaluasiKosong($labelBabSingkat);
        }

        $userId = Auth::id();

        $skorSiswa = (int) $hasil['skor_siswa'];
        $skorMemo = (int) $hasil['skor_memo'];

        $xpHitung = $this->hitungXpDariEvaluasi($skorSiswa, $hasil['penilaian_bab'] ?? []);
        $xpDidapat = $this->tambahXpUser($userId, $xpHitung);

        $evaluasiTersimpan = array_merge($hasil, [
            'jumlah_pesan' => $metrik['total_interaksi'],
            'jumlah_pesan_siswa' => $metrik['jumlah_pesan_siswa'],
            'aktivitas_belajar' => $metrik['aktivitas_teks'],
        ]);

        $sesi->update([
            'status' => 'selesai',
            'selesai_at' => now(),
            'durasi_detik' => $metrik['selisih_detik'],
            'skor_siswa' => $skorSiswa,
            'skor_memo' => $skorMemo,
            'xp' => $xpDidapat,
            'evaluasi' => $evaluasiTersimpan,
        ]);

        if ($xpDidapat > 0) {
            XpRiwayat::catat(
                (int) $userId,
                'memo',
                $xpDidapat,
                Str::limit('Sesi mengajar Memo — ' . $hasil['materi_dipelajari'], 240),
                'memo:' . $sesi->id,
                null,
                (int) $sesi->id
            );
        }

        try {
            $this->simpanProgressKeDatabase([
                'bab_fokus' => $hasil['materi_dipelajari'],
                'jumlah_pesan' => $metrik['total_interaksi'],
                'jumlah_pesan_siswa' => $metrik['jumlah_pesan_siswa'],
                'durasi_detik' => $metrik['selisih_detik'],
                'skor_pemahaman_memo' => $skorMemo,
                'skor_pemahaman_siswa' => $skorSiswa,
                'xp_didapat' => $xpDidapat,
                'indikator' => [
                    'materi_dipelajari' => $hasil['materi_dipelajari'],
                    'tingkat_pemahaman' => $hasil['tingkat_pemahaman'],
                    'aktivitas_belajar' => $metrik['aktivitas_teks'],
                    'durasi_belajar' => $metrik['durasi_belajar'],
                    'hasil_evaluasi' => $hasil['hasil_evaluasi'],
                    'rekomendasi_belajar' => $hasil['rekomendasi_belajar'],
                    'riwayat_pembelajaran' => $this->riwayatDariDb($userId),
                ],
            ]);
        } catch (Throwable $e) {
            report($e);
        }

        $redirectUrl = url('/progress-memo');

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl);
    }

    public function progress()
    {
        $userId = Auth::id();

        $sesiSelesai = MemoSesi::where('user_id', $userId)
            ->where('status', 'selesai')
            ->orderByDesc('selesai_at')
            ->take(self::MAX_RIWAYAT_SESI)
            ->get();

        $terakhir = $sesiSelesai->first();
        $hasilProgress = null;

        if ($terakhir) {
            $ev = is_array($terakhir->evaluasi) ? $terakhir->evaluasi : [];

            $hasilProgress = [
                'bab_fokus' => $ev['materi_dipelajari'] ?? 'Bab 1–4 Sejarah Indonesia',
                'bab_lemah' => $ev['bab_lemah'] ?? 'Belum teridentifikasi',
                'waktu_selesai' => $terakhir->selesai_at
                    ? $terakhir->selesai_at->format('d M Y • H:i')
                    : '-',
                'jumlah_pesan' => (int) ($ev['jumlah_pesan'] ?? 0),
                'jumlah_pesan_siswa' => (int) ($ev['jumlah_pesan_siswa'] ?? 0),
                'durasi_belajar' => $this->formatDurasi((int) $terakhir->durasi_detik),
                'skor_pemahaman_memo' => (int) $terakhir->skor_memo,
                'skor_pemahaman_siswa' => (int) $terakhir->skor_siswa,
                'xp_didapat' => (int) $terakhir->xp,
                'penilaian_bab' => $ev['penilaian_bab'] ?? [],
                'indikator' => [
                    'materi_dipelajari' => $ev['materi_dipelajari'] ?? null,
                    'bab_lemah' => $ev['bab_lemah'] ?? 'Belum teridentifikasi',
                    'skor_pemahaman_memo' => (int) $terakhir->skor_memo,
                    'skor_pemahaman_siswa' => (int) $terakhir->skor_siswa,
                    'xp_didapat' => (int) $terakhir->xp,
                    'tingkat_pemahaman' => $ev['tingkat_pemahaman'] ?? null,
                    'aktivitas_belajar' => $ev['aktivitas_belajar'] ?? null,
                    'durasi_belajar' => $this->formatDurasi((int) $terakhir->durasi_detik),
                    'hasil_evaluasi' => $ev['hasil_evaluasi'] ?? null,
                    'rekomendasi_belajar' => $ev['rekomendasi_belajar'] ?? null,
                ],
            ];
        }

        $riwayatPembelajaran = $this->riwayatDariDb($userId);

        $daftarBab = Materi::whereBetween('urutan_bab', [1, 4])
            ->orderBy('urutan_bab', 'asc')
            ->get();

        return view('progressmemo', compact('hasilProgress', 'riwayatPembelajaran', 'daftarBab'));
    }
}