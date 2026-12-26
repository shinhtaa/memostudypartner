<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NilaiController extends Controller
{
    public const KKM = 100;

    public function index(Request $request)
    {
        $user = Auth::user();
        $keyword = trim((string) $request->query('q', ''));

        $lulusIds = [];
        $nilaiTertinggiPerBab = [];

        if ($user && Schema::hasTable('progres_moduls')) {
            $rows = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->get();

            foreach ($rows as $row) {
                $idBab = (int) $row->materi_id;

                $nilaiRow = (Schema::hasColumn('progres_moduls', 'nilai') && isset($row->nilai) && $row->nilai !== null)
                    ? max(0, min(100, (int) $row->nilai))
                    : null;

                $pernahLulus = !empty($row->lulus) || ($nilaiRow !== null && $nilaiRow >= self::KKM);

                if ($pernahLulus) {
                    $lulusIds[] = $idBab;
                    $nilaiRow = max($nilaiRow ?? 0, self::KKM);
                }

                if ($nilaiRow !== null) {
                    $nilaiTertinggiPerBab[$idBab] = isset($nilaiTertinggiPerBab[$idBab])
                        ? max($nilaiTertinggiPerBab[$idBab], $nilaiRow)
                        : $nilaiRow;
                }
            }
        }

        $lulusIds = array_values(array_unique($lulusIds));

        $queryMateri = Materi::query()->orderBy('urutan_bab', 'asc');
        if ($keyword !== '') {
            $queryMateri->where(function ($q) use ($keyword) {
                $q->where('judul_bab', 'like', "%{$keyword}%")
                  ->orWhere('ringkasan', 'like', "%{$keyword}%");
            });
        }

        $semuaMateri = Schema::hasTable('materis')
            ? $queryMateri->get()
            : collect();

        $daftarNilaiBab = [];
        $totalNilaiTercatat = 0;
        $jumlahBabBernilai = 0;
        $jumlahBabLulus = 0;

        foreach ($semuaMateri as $bab) {
            $idBab = (int) $bab->id;
            $sudahLulus = in_array($idBab, $lulusIds, true);

            $nilai = $nilaiTertinggiPerBab[$idBab] ?? ($sudahLulus ? self::KKM : null);
            if ($sudahLulus) {
                $nilai = max($nilai ?? 0, self::KKM);
            }

            $salahSubbabRaw = !$sudahLulus ? session("kuis_remedial_counts_{$idBab}", []) : [];
            $salahSubbab = is_array($salahSubbabRaw) ? $salahSubbabRaw : [];
            $adaSubbabSalah = !$sudahLulus && !empty($salahSubbab);
            $adaRemedial = !$sudahLulus && ($adaSubbabSalah || ($nilai !== null && $nilai < self::KKM));

            if ($sudahLulus) {
                $jumlahBabLulus++;
            }

            if ($nilai !== null) {
                $totalNilaiTercatat += $nilai;
                $jumlahBabBernilai++;
            }

            if ($sudahLulus) {
                $statusLabel = 'Lulus (100%)';
                $statusTipe = 'lulus';
            } elseif ($adaRemedial) {
                $statusLabel = 'Perlu Remedial';
                $statusTipe = 'remedial';
            } elseif ($nilai !== null) {
                $statusLabel = 'Belum Lulus (Target 100)';
                $statusTipe = 'belum_lulus';
            } else {
                $statusLabel = 'Belum Dikerjakan';
                $statusTipe = 'kosong';
            }

            $daftarNilaiBab[] = [
                'bab' => $bab,
                'nilai' => $nilai,
                'sudah_lulus' => $sudahLulus,
                'status_label' => $statusLabel,
                'status_tipe' => $statusTipe,
                'subbab_remedial' => $adaRemedial ? array_keys($salahSubbab) : [],
            ];
        }

        $rataRataNilai = $jumlahBabBernilai > 0
            ? (int) round($totalNilaiTercatat / $jumlahBabBernilai)
            : 0;

        $totalBab = max(1, $semuaMateri->count());
        $persenKetuntasan = min(100, (int) round(($jumlahBabLulus / $totalBab) * 100));

        return view('nilai', [
            'kkm' => self::KKM,
            'daftarNilaiBab' => $daftarNilaiBab,
            'rataRataNilai' => $rataRataNilai,
            'jumlahBabBernilai' => $jumlahBabBernilai,
            'jumlahBabLulus' => $jumlahBabLulus,
            'totalBabMateri' => $semuaMateri->count(),
            'persenKetuntasan' => $persenKetuntasan,
            'keyword' => $keyword,
        ]);
    }
}