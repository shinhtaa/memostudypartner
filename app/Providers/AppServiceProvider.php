<?php

namespace App\Providers;

use App\Models\Materi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const MAX_XP = 500;
    public const MAX_LEVEL = 5;

    public static function hitungLevelFromXp(int $totalXp): int
    {
        $xp = min(self::MAX_XP, max(0, $totalXp));

        if ($xp >= 400) {
            return 5;
        }
        if ($xp >= 300) {
            return 4;
        }
        if ($xp >= 200) {
            return 3;
        }
        if ($xp >= 100) {
            return 2;
        }

        return 1;
    }

    public function register(): void
    {
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            $xp = Schema::hasColumn('users', 'xp')
                ? min(self::MAX_XP, max(0, (int) ($user->xp ?? 0)))
                : 0;
            $level = self::hitungLevelFromXp($xp);

            $babLulusIds = [];
            $nilaiPerBab = [];

            if (Schema::hasTable('progres_moduls')) {
                $rowsProgres = DB::table('progres_moduls')
                    ->where('user_id', $user->id)
                    ->get();

                foreach ($rowsProgres as $row) {
                    $materiId = (int) $row->materi_id;
                    if (!empty($row->lulus)) {
                        $babLulusIds[] = $materiId;
                    }
                    if (Schema::hasColumn('progres_moduls', 'nilai') && isset($row->nilai) && $row->nilai !== null) {
                        $nilaiPerBab[$materiId] = max(0, min(100, (int) $row->nilai));
                    } elseif (!empty($row->lulus)) {
                        $nilaiPerBab[$materiId] = 100;
                    }
                }
            }

            $babLulusIds = array_values(array_unique(array_map('intval', $babLulusIds)));

            $semuaBab = Schema::hasTable('materis')
                ? Materi::orderBy('urutan_bab', 'asc')->get()
                : collect();

            $daftarBabStatus = [];
            $bisaBukaBabBerikutnya = true;

            foreach ($semuaBab as $bab) {
                $idBab = (int) $bab->id;
                $sudahLulus = in_array($idBab, $babLulusIds, true);

                if ($sudahLulus) {
                    $status = 'lulus';
                    $bisaBukaBabBerikutnya = true;
                } elseif ($bisaBukaBabBerikutnya) {
                    $status = 'terbuka';
                    $bisaBukaBabBerikutnya = false;
                } else {
                    $status = 'terkunci';
                }

                $daftarBabStatus[] = [
                    'bab' => $bab,
                    'status' => $status,
                    'nilai' => $nilaiPerBab[$idBab] ?? null,
                ];
            }

            $view->with([
                'dashboardXp' => $xp,
                'dashboardLevel' => $level,
                'dashboardJumlahBabLulus' => count($babLulusIds),
                'dashboardDaftarBab' => $daftarBabStatus,
            ]);
        });
    }
}