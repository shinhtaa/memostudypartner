<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Soal;
use App\Providers\AppServiceProvider;
use App\Support\XpRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KuisBabController extends Controller
{
    public const MAX_XP = 500;
    public const MAX_LEVEL = 5;
    public const XP_KUIS_UTAMA = 50;
    public const XP_REMEDIAL = 25;

    private function hitungLevelDariXp(int $totalXp): int
    {
        return AppServiceProvider::hitungLevelFromXp($totalXp);
    }

    private function cekSudahLulusBab(Materi $materi): bool
    {
        $idBab = (int) $materi->id;
        if (in_array($idBab, array_map('intval', (array) session('kuis_bab_lulus_ids', [])), true)) {
            return true;
        }

        $user = Auth::user();
        if ($user && Schema::hasTable('progres_moduls')) {
            $row = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->where('materi_id', $materi->id)
                ->first();

            if ($row) {
                $nilaiRow = (Schema::hasColumn('progres_moduls', 'nilai') && isset($row->nilai) && $row->nilai !== null)
                    ? (int) $row->nilai
                    : null;

                if (!empty($row->lulus) || ($nilaiRow !== null && $nilaiRow >= 100)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function ambilRemedialCounts(Materi $materi): array
    {
        if ($this->cekSudahLulusBab($materi)) {
            return [];
        }

        $sessionKey = "kuis_remedial_counts_{$materi->id}";
        $counts = session($sessionKey, []);

        if (is_array($counts) && !empty($counts)) {
            return $counts;
        }

        $user = Auth::user();
        if ($user && Schema::hasTable('progres_moduls')) {
            $row = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->where('materi_id', $materi->id)
                ->first();

            if ($row && empty($row->lulus)) {
                foreach (['remedial_counts', 'subbab_remedial', 'remedial_subbab'] as $col) {
                    if (Schema::hasColumn('progres_moduls', $col) && !empty($row->{$col})) {
                        $decoded = is_array($row->{$col})
                            ? $row->{$col}
                            : json_decode((string) $row->{$col}, true);

                        if (is_array($decoded) && !empty($decoded)) {
                            session([$sessionKey => $decoded]);
                            return $decoded;
                        }
                    }
                }
            }
        }

        return [];
    }

    private function simpanRemedialCounts(Materi $materi, ?array $counts): void
    {
        $sessionKey = "kuis_remedial_counts_{$materi->id}";

        if (empty($counts)) {
            session()->forget($sessionKey);
        } else {
            session([$sessionKey => $counts]);
        }

        $user = Auth::user();
        if ($user && Schema::hasTable('progres_moduls')) {
            foreach (['remedial_counts', 'subbab_remedial', 'remedial_subbab'] as $col) {
                if (Schema::hasColumn('progres_moduls', $col)) {
                    DB::table('progres_moduls')
                        ->where('user_id', $user->id)
                        ->where('materi_id', $materi->id)
                        ->update([
                            $col => empty($counts) ? null : json_encode($counts),
                            'updated_at' => now(),
                        ]);
                }
            }
        }
    }

    private function ambilPaketSoal(Materi $materi, string $mode, array $remedialCounts): Collection
    {
        $soalUtama = Soal::where('materi_id', $materi->id)
            ->where('tipe_soal', 'utama')
            ->orderBy('id', 'asc')
            ->get();

        if ($mode !== 'remedial') {
            return $soalUtama;
        }

        // Jika sudah lulus 100 sebelumnya lalu buka mode remedial, tetap tampilkan soal remedial bab ini
        if (empty($remedialCounts)) {
            $semuaRemedialBab = Soal::where('materi_id', $materi->id)
                ->where('tipe_soal', 'remedial')
                ->orderBy('id', 'asc')
                ->get();

            return $soalUtama->concat($semuaRemedialBab)->values();
        }

        $soalRemedialTerpilih = collect();
        $sudahDipakaiIds = [];

        foreach ($remedialCounts as $subbab => $jumlahSalah) {
            $jumlahAmbil = max(0, (int) $jumlahSalah);
            if ($jumlahAmbil === 0) {
                continue;
            }

            $kandidatRemedial = Soal::where('materi_id', $materi->id)
                ->where('tipe_soal', 'remedial')
                ->where('subbab', $subbab)
                ->whereNotIn('id', $sudahDipakaiIds)
                ->orderBy('id', 'asc')
                ->limit($jumlahAmbil)
                ->get();

            foreach ($kandidatRemedial as $item) {
                $soalRemedialTerpilih->push($item);
                $sudahDipakaiIds[] = $item->id;
            }

            $kurang = $jumlahAmbil - $kandidatRemedial->count();
            if ($kurang > 0) {
                $tambahanRemedial = Soal::where('materi_id', $materi->id)
                    ->where('tipe_soal', 'remedial')
                    ->whereNotIn('id', $sudahDipakaiIds)
                    ->orderBy('id', 'asc')
                    ->limit($kurang)
                    ->get();

                foreach ($tambahanRemedial as $item) {
                    $soalRemedialTerpilih->push($item);
                    $sudahDipakaiIds[] = $item->id;
                }
            }
        }

        return $soalUtama->concat($soalRemedialTerpilih)->values();
    }

    public function show(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);
        $requestedMode = $request->query('mode');
        $remedialCounts = $this->ambilRemedialCounts($materi);
        $sudahLulus = $this->cekSudahLulusBab($materi);

        if ($requestedMode === 'remedial') {
            $mode = 'remedial';
            $soals = $this->ambilPaketSoal($materi, 'remedial', $remedialCounts);
        } elseif (!$sudahLulus && !empty($remedialCounts) && $requestedMode === null) {
            $mode = 'remedial';
            $soals = $this->ambilPaketSoal($materi, 'remedial', $remedialCounts);
        } else {
            $mode = 'normal';
            $remedialCounts = [];
            $soals = $this->ambilPaketSoal($materi, 'normal', []);
        }

        return view('kuisbab', compact(
            'materi',
            'soals',
            'mode',
            'remedialCounts'
        ));
    }

    public function submit(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);
        $user = Auth::user();
        $sudahLulusBabIni = $this->cekSudahLulusBab($materi);

        $modeInput = $request->input('mode', 'normal');
        $remedialCounts = $this->ambilRemedialCounts($materi);

        if (!$sudahLulusBabIni && empty($remedialCounts) && $request->filled('remedial_counts')) {
            $decoded = json_decode((string) $request->input('remedial_counts'), true);
            if (is_array($decoded)) {
                $remedialCounts = $decoded;
            }
        }

        $mode = ($modeInput === 'remedial') ? 'remedial' : 'normal';
        $soals = $this->ambilPaketSoal($materi, $mode, $remedialCounts);

        $jawabanSiswa = $request->input('jawaban', []);
        $totalSoal = $soals->count();
        $jumlahBenar = 0;
        $detailHasil = [];
        $salahPerSubbabBaru = [];

        foreach ($soals as $soal) {
            $pilihan = strtoupper(trim((string) ($jawabanSiswa[$soal->id] ?? '')));
            $kunci = strtoupper(trim((string) $soal->kunci_jawaban));
            $benar = ($pilihan !== '' && $pilihan === $kunci);

            if ($benar) {
                $jumlahBenar++;
            } else {
                $subbabKey = !empty($soal->subbab) ? trim((string) $soal->subbab) : 'Umum';
                $salahPerSubbabBaru[$subbabKey] = ($salahPerSubbabBaru[$subbabKey] ?? 0) + 1;
            }

            $detailHasil[] = [
                'soal_id' => $soal->id,
                'pertanyaan' => $soal->pertanyaan,
                'subbab' => $soal->subbab,
                'tipe_soal' => $soal->tipe_soal,
                'jawaban_siswa' => $pilihan ?: '-',
                'kunci' => $kunci,
                'benar' => $benar,
            ];
        }

        $subbabSalah = array_keys($salahPerSubbabBaru);
        $lulusSeratusPersen = ($totalSoal > 0 && $jumlahBenar === $totalSoal);
        $nilaiPersen = $totalSoal > 0 ? (int) round(($jumlahBenar / $totalSoal) * 100) : 0;

        $xpDidapat = 0;
        $xpTerbaru = ($user && Schema::hasColumn('users', 'xp'))
            ? min(self::MAX_XP, max(0, (int) ($user->xp ?? 0)))
            : 0;
        $levelTerbaru = $this->hitungLevelDariXp($xpTerbaru);
        $sudahLulusSebelumnya = $sudahLulusBabIni;

        if ($user && Schema::hasTable('progres_moduls')) {
            $existingProgres = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->where('materi_id', $materi->id)
                ->first();

            $nilaiLama = ($existingProgres && Schema::hasColumn('progres_moduls', 'nilai') && isset($existingProgres->nilai) && $existingProgres->nilai !== null)
                ? (int) $existingProgres->nilai
                : null;

            $sudahLulusSebelumnya = $sudahLulusSebelumnya
                || ($existingProgres && !empty($existingProgres->lulus))
                || ($nilaiLama !== null && $nilaiLama >= 100);

            $nilaiSimpan = $lulusSeratusPersen ? 100 : $nilaiPersen;
            if ($nilaiLama !== null) {
                $nilaiSimpan = max($nilaiLama, $nilaiSimpan);
            }
            if ($sudahLulusSebelumnya) {
                $nilaiSimpan = max(100, $nilaiSimpan);
            }

            $dataProgres = [
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('progres_moduls', 'sudah_baca')) {
                $dataProgres['sudah_baca'] = true;
            }
            if (Schema::hasColumn('progres_moduls', 'nilai')) {
                $dataProgres['nilai'] = $nilaiSimpan;
            }
            if ($lulusSeratusPersen || $sudahLulusSebelumnya) {
                $dataProgres['lulus'] = true;
                if ($lulusSeratusPersen && Schema::hasColumn('progres_moduls', 'selesai_at')) {
                    $dataProgres['selesai_at'] = now();
                }
            } elseif (Schema::hasColumn('progres_moduls', 'lulus')) {
                $dataProgres['lulus'] = false;
            }

            if ($existingProgres) {
                DB::table('progres_moduls')
                    ->where('id', $existingProgres->id)
                    ->update($dataProgres);
            } else {
                if (Schema::hasColumn('progres_moduls', 'created_at')) {
                    $dataProgres['created_at'] = now();
                }
                DB::table('progres_moduls')->insert(array_merge([
                    'user_id' => $user->id,
                    'materi_id' => $materi->id,
                ], $dataProgres));
            }

            if ($lulusSeratusPersen && !$sudahLulusSebelumnya) {
                $xpKandidat = $mode === 'remedial' ? self::XP_REMEDIAL : self::XP_KUIS_UTAMA;
                $xpSebelum = Schema::hasColumn('users', 'xp')
                    ? min(self::MAX_XP, max(0, (int) ($user->xp ?? 0)))
                    : 0;

                $xpTerbaru = min(self::MAX_XP, $xpSebelum + $xpKandidat);
                $xpDidapat = max(0, $xpTerbaru - $xpSebelum);
                $levelTerbaru = $this->hitungLevelDariXp($xpTerbaru);

                $updateUser = [];
                if (Schema::hasColumn('users', 'xp')) {
                    $updateUser['xp'] = $xpTerbaru;
                }
                if (Schema::hasColumn('users', 'level')) {
                    $updateUser['level'] = $levelTerbaru;
                }

                if (!empty($updateUser)) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update($updateUser);
                }

                if ($xpDidapat > 0) {
                    $adalahRemedial = ($mode === 'remedial');
                    $namaBab = 'Bab ' . $materi->urutan_bab . ': ' . $materi->judul_bab;

                    XpRiwayat::catat(
                        (int) $user->id,
                        $adalahRemedial ? 'remedial' : 'kuis',
                        $xpDidapat,
                        ($adalahRemedial ? 'Lulus remedial ' : 'Lulus kuis ') . $namaBab,
                        ($adalahRemedial ? 'remedial:' : 'kuis:') . $materi->id,
                        (int) $materi->id
                    );
                }
            }
        }

        if ($lulusSeratusPersen || $sudahLulusSebelumnya) {
            $this->simpanRemedialCounts($materi, null);
            $salahPerSubbabBaru = [];
            $subbabSalah = [];
        } elseif (!empty($salahPerSubbabBaru)) {
            $this->simpanRemedialCounts($materi, $salahPerSubbabBaru);
        } else {
            $this->simpanRemedialCounts($materi, null);
        }

        return view('kuisbabhasil', compact(
            'materi',
            'mode',
            'totalSoal',
            'jumlahBenar',
            'nilaiPersen',
            'lulusSeratusPersen',
            'detailHasil',
            'subbabSalah',
            'salahPerSubbabBaru',
            'xpDidapat',
            'xpTerbaru',
            'levelTerbaru'
        ));
    }
}