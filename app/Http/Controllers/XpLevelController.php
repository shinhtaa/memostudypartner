<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Providers\AppServiceProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class XpLevelController extends Controller
{
    public const MAX_XP = 500;
    public const MAX_LEVEL = 5;

    private function hitungLevel(int $xp): int
    {
        return AppServiceProvider::hitungLevelFromXp($xp);
    }

    private function metadataLevel(int $level): array
    {
        $daftar = [
            1 => [
                'level' => 1,
                'nama' => 'Pemula Sejarah',
                'min_xp' => 0,
                'max_xp' => 99,
                'deskripsi' => 'Tahap awal mengenal modul Sejarah Kelas 11 dan mulai mengumpulkan XP.',
            ],
            2 => [
                'level' => 2,
                'nama' => 'Penjelajah Arsip',
                'min_xp' => 100,
                'max_xp' => 199,
                'deskripsi' => 'Sudah mulai menuntaskan bacaan modul dan kuis bab awal.',
            ],
            3 => [
                'level' => 3,
                'nama' => 'Penelaah Peristiwa',
                'min_xp' => 200,
                'max_xp' => 299,
                'deskripsi' => 'Melewati pertengahan materi dan aktif menguji pemahaman bab.',
            ],
            4 => [
                'level' => 4,
                'nama' => 'Analis Sejarah',
                'min_xp' => 300,
                'max_xp' => 399,
                'deskripsi' => 'Mendekati ketuntasan seluruh bab dan memperdalam analisis sejarah.',
            ],
            5 => [
                'level' => 5,
                'nama' => 'Mentor Memo',
                'min_xp' => 400,
                'max_xp' => 500,
                'deskripsi' => 'Tingkat tertinggi (Max Level 5) untuk siswa yang konsisten menuntaskan materi.',
            ],
        ];

        return $daftar[$level] ?? $daftar[1];
    }

    private function ambilRiwayatXp(int $userId)
    {
        if (!Schema::hasTable('xp_riwayats')) {
            return collect();
        }

        return DB::table('xp_riwayats')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
            ->map(function ($r) {
                $r->waktu = Carbon::parse($r->created_at);
                return $r;
            });
    }

    /**
     * Total XP per sumber (modul, kuis, remedial, memo, penyesuaian).
     */
    private function totalXpPerSumber(int $userId): array
    {
        if (!Schema::hasTable('xp_riwayats')) {
            return [];
        }

        return DB::table('xp_riwayats')
            ->where('user_id', $userId)
            ->selectRaw('sumber, SUM(xp) as total')
            ->groupBy('sumber')
            ->pluck('total', 'sumber')
            ->map(fn ($v) => (int) $v)
            ->all();
    }

    private function kumpulkanDataProgres(): array
    {
        $user = Auth::user();

        $bacaIds = [];
        $lulusIds = [];
        $nilaiPerBab = [];
        $xpMemoPerBab = [];

        if ($user && Schema::hasTable('progres_moduls')) {
            $rows = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->get();

            foreach ($rows as $row) {
                $idBab = (int) $row->materi_id;

                if (Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($row->sudah_baca)) {
                    $bacaIds[] = $idBab;
                }
                if (!empty($row->lulus)) {
                    $lulusIds[] = $idBab;
                    $bacaIds[] = $idBab;
                }
                if (Schema::hasColumn('progres_moduls', 'nilai') && isset($row->nilai) && $row->nilai !== null) {
                    $nilaiPerBab[$idBab] = max(0, min(100, (int) $row->nilai));
                } elseif (!empty($row->lulus)) {
                    $nilaiPerBab[$idBab] = 100;
                }
                if (Schema::hasColumn('progres_moduls', 'xp_memo') && isset($row->xp_memo)) {
                    $xpMemoPerBab[$idBab] = min(80, max(0, (int) $row->xp_memo));
                }
            }
        }

        $bacaIds = array_values(array_unique($bacaIds));
        $lulusIds = array_values(array_unique($lulusIds));

        $xpBacaTotal = min(80, count($bacaIds) * 20);
        $xpKuisTotal = min(200, count($lulusIds) * 50);
        $xpMemoTotal = min(220, array_sum($xpMemoPerBab));

        $riwayatXp = collect();
        if ($user) {
            $riwayatXp = $this->ambilRiwayatXp($user->id);
            $totalSumber = $this->totalXpPerSumber($user->id);

            if (!empty($totalSumber)) {
                $xpBacaTotal = max(0, $totalSumber['modul'] ?? 0);
                $xpKuisTotal = max(0, ($totalSumber['kuis'] ?? 0) + ($totalSumber['remedial'] ?? 0));
                $xpMemoTotal = max(0, ($totalSumber['memo'] ?? 0) + ($totalSumber['penyesuaian'] ?? 0));
            }
        }

        $totalXp = ($user && Schema::hasColumn('users', 'xp'))
            ? min(self::MAX_XP, max(0, (int) ($user->xp ?? 0)))
            : min(self::MAX_XP, $xpBacaTotal + $xpKuisTotal + $xpMemoTotal);

        $levelAktif = $this->hitungLevel($totalXp);

        $semuaMateri = Schema::hasTable('materis')
            ? Materi::orderBy('urutan_bab', 'asc')->get()
            : collect();

        $rincianBab = [];
        foreach ($semuaMateri as $bab) {
            $idBab = (int) $bab->id;
            $sudahBaca = in_array($idBab, $bacaIds, true);
            $sudahLulus = in_array($idBab, $lulusIds, true);

            $xpBacaBab = $sudahBaca ? 20 : 0;
            $xpKuisBab = $sudahLulus ? 50 : 0;
            $xpMemoBab = (int) ($xpMemoPerBab[$idBab] ?? 0);
            $totalXpBab = min(self::MAX_XP, $xpBacaBab + $xpKuisBab + $xpMemoBab);

            $rincianBab[] = [
                'bab' => $bab,
                'sudah_baca' => $sudahBaca,
                'sudah_lulus' => $sudahLulus,
                'nilai' => $nilaiPerBab[$idBab] ?? null,
                'xp_baca' => $xpBacaBab,
                'xp_kuis' => $xpKuisBab,
                'xp_memo' => $xpMemoBab,
                'total_xp_bab' => $totalXpBab,
            ];
        }

        $daftarLevel = [
            $this->metadataLevel(1),
            $this->metadataLevel(2),
            $this->metadataLevel(3),
            $this->metadataLevel(4),
            $this->metadataLevel(5),
        ];

        $infoLevelAktif = $this->metadataLevel($levelAktif);
        $infoLevelBerikutnya = $levelAktif < self::MAX_LEVEL
            ? $this->metadataLevel($levelAktif + 1)
            : null;

        $persenMaxXp = (int) round(($totalXp / self::MAX_XP) * 100);

        $xpMenujuLevelBerikutnya = 0;
        $persenLevelSaatIni = 100;

        if ($infoLevelBerikutnya) {
            $batasBawah = $infoLevelAktif['min_xp'];
            $batasAtas = $infoLevelBerikutnya['min_xp'];
            $xpMenujuLevelBerikutnya = max(0, $batasAtas - $totalXp);
            $rentang = max(1, $batasAtas - $batasBawah);
            $persenLevelSaatIni = min(100, max(0, (int) round((($totalXp - $batasBawah) / $rentang) * 100)));
        }

        return [
            'totalXp' => $totalXp,
            'maxXp' => self::MAX_XP,
            'persenMaxXp' => $persenMaxXp,
            'levelAktif' => $levelAktif,
            'maxLevel' => self::MAX_LEVEL,
            'infoLevelAktif' => $infoLevelAktif,
            'infoLevelBerikutnya' => $infoLevelBerikutnya,
            'xpMenujuLevelBerikutnya' => $xpMenujuLevelBerikutnya,
            'persenLevelSaatIni' => $persenLevelSaatIni,
            'xpBacaTotal' => $xpBacaTotal,
            'xpKuisTotal' => $xpKuisTotal,
            'xpMemoTotal' => $xpMemoTotal,
            'rincianBab' => $rincianBab,
            'daftarLevel' => $daftarLevel,
            'riwayatXp' => $riwayatXp,
        ];
    }

    public function xp()
    {
        $data = $this->kumpulkanDataProgres();

        return view('xp', $data);
    }

    public function level()
    {
        $data = $this->kumpulkanDataProgres();

        return view('level', $data);
    }
}