<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SiswaController extends Controller
{
    public const KKM = 100;
    public const JUMLAH_BAB_RATA_RATA = 4;

    private function hitungLevelDariXp(int $xp): int
    {
        $xp = max(0, min(400, $xp));

        if ($xp >= 370) {
            return 5;
        }
        if ($xp >= 270) {
            return 4;
        }
        if ($xp >= 170) {
            return 3;
        }
        if ($xp >= 80) {
            return 2;
        }

        return 1;
    }

    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $querySiswa = User::where('role', '!=', 'admin');
        if ($keyword !== '') {
            $querySiswa->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $siswas = $querySiswa->latest()->get();

        $semuaMateri = Schema::hasTable('materis')
            ? Materi::whereBetween('urutan_bab', [1, 4])
                ->orderBy('urutan_bab', 'asc')
                ->get()
            : collect();

        $progresSemua = Schema::hasTable('progres_moduls')
            ? DB::table('progres_moduls')->get()->groupBy('user_id')
            : collect();

        $memoSemua = Schema::hasTable('memo_progresses')
            ? DB::table('memo_progresses')->get()->keyBy('user_id')
            : collect();

        $hasNilaiCol = Schema::hasTable('progres_moduls') && Schema::hasColumn('progres_moduls', 'nilai');
        $hasSudahBacaCol = Schema::hasTable('progres_moduls') && Schema::hasColumn('progres_moduls', 'sudah_baca');

        $rekapSiswa = $siswas->map(function ($siswa) use (
            $semuaMateri,
            $progresSemua,
            $memoSemua,
            $hasNilaiCol,
            $hasSudahBacaCol
        ) {
            $rowsUser = collect($progresSemua->get($siswa->id, []));

            $lulusIds = [];
            $nilaiPerBab = [];
            $bacaIds = [];
            $remedialIds = [];

            foreach ($rowsUser as $row) {
                $idBab = (int) $row->materi_id;

                if (!empty($row->lulus)) {
                    $lulusIds[] = $idBab;

                    $isRemedial = (isset($row->jenis_kuis) && strtolower((string) $row->jenis_kuis) === 'remedial')
                        || (!empty($row->is_remedial));
                    if ($isRemedial) {
                        $remedialIds[] = $idBab;
                    }
                }

                if ($hasSudahBacaCol && !empty($row->sudah_baca)) {
                    $bacaIds[] = $idBab;
                } elseif (!empty($row->lulus)) {
                    $bacaIds[] = $idBab;
                }

                if ($hasNilaiCol && isset($row->nilai) && $row->nilai !== null) {
                    $nilaiPerBab[$idBab] = max(0, min(100, (int) $row->nilai));
                } elseif (!empty($row->lulus)) {
                    $nilaiPerBab[$idBab] = self::KKM;
                }
            }

            $lulusIds = array_values(array_unique($lulusIds));
            $bacaIds = array_values(array_unique($bacaIds));
            $remedialIds = array_values(array_unique($remedialIds));

            $totalNilaiEmpatBab = 0;
            $jumlahBabLulus = 0;
            $detailBab = [];

            foreach ($semuaMateri as $bab) {
                $idBab = (int) $bab->id;
                $sudahLulus = in_array($idBab, $lulusIds, true);
                $sudahBaca = in_array($idBab, $bacaIds, true);
                $nilai = $nilaiPerBab[$idBab] ?? ($sudahLulus ? self::KKM : null);

                if ($sudahLulus) {
                    $jumlahBabLulus++;
                }

                $totalNilaiEmpatBab += ($nilai !== null ? $nilai : 0);

                if ($sudahLulus) {
                    $statusLabel = 'Lulus (100%)';
                } elseif ($nilai !== null) {
                    $statusLabel = 'Belum Lulus (Target 100)';
                } else {
                    $statusLabel = 'Belum Dikerjakan';
                }

                $detailBab[] = [
                    'urutan_bab' => $bab->urutan_bab,
                    'judul_bab' => $bab->judul_bab,
                    'sudah_baca' => $sudahBaca,
                    'sudah_lulus' => $sudahLulus,
                    'nilai' => $nilai,
                    'status_label' => $statusLabel,
                ];
            }

            $rataRataNilai = (int) round($totalNilaiEmpatBab / self::JUMLAH_BAB_RATA_RATA);

            $xpModul = count($bacaIds) * 20;
            $xpKuis = 0;
            foreach ($lulusIds as $idLulus) {
                $xpKuis += in_array($idLulus, $remedialIds, true) ? 25 : 50;
            }

            $memoRow = $memoSemua->get($siswa->id);
            $xpMemo = ($memoRow && isset($memoRow->xp_didapat)) ? max(0, (int) $memoRow->xp_didapat) : 0;

            $xpHitung = min(400, $xpModul + $xpKuis + $xpMemo);
            $xpDb = (int) ($siswa->xp ?? 0);
            $xpFinal = $xpDb > 0 ? min(400, $xpDb) : $xpHitung;
            $levelFinal = $this->hitungLevelDariXp($xpFinal);

            return [
                'model' => $siswa,
                'rata_rata_nilai' => $rataRataNilai,
                'jumlah_bab_lulus' => $jumlahBabLulus,
                'total_bab' => self::JUMLAH_BAB_RATA_RATA,
                'xp' => $xpFinal,
                'level' => $levelFinal,
                'skor_memo_siswa' => $memoRow->skor_pemahaman_siswa ?? null,
                'skor_memo_ai' => $memoRow->skor_pemahaman_memo ?? null,
                'bab_lemah' => $memoRow->bab_lemah ?? null,
                'detail_bab' => $detailBab,
            ];
        });

        return view('admin.data siswa & nilai.siswa', [
            'siswas' => $siswas,
            'rekapSiswa' => $rekapSiswa,
            'keyword' => $keyword,
            'kkm' => self::KKM,
        ]);
    }

    public function destroy($id)
    {
        $siswa = User::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')
            ->with('status', 'Akun siswa berhasil dihapus.');
    }
}