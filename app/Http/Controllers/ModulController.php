<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Providers\AppServiceProvider;
use App\Support\XpRiwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModulController extends Controller
{
    public const MAX_XP = 500;
    public const XP_BACA_MODUL = 20;

    private function hitungLevelDariXp(int $totalXp): int
    {
        return AppServiceProvider::hitungLevelFromXp($totalXp);
    }

    public function index(Request $request)
    {
        $query = Materi::query()->orderBy('urutan_bab', 'asc');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_bab', 'like', "%{$keyword}%")
                  ->orWhere('ringkasan', 'like', "%{$keyword}%");
            });
        }

        $materis = $query->get();
        $babSelesaiIds = [];
        $babSudahBacaIds = [];

        if (Auth::check() && Schema::hasTable('progres_moduls')) {
            $babSelesaiIds = DB::table('progres_moduls')
                ->where('user_id', Auth::id())
                ->where('lulus', true)
                ->pluck('materi_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (Schema::hasColumn('progres_moduls', 'sudah_baca')) {
                $babSudahBacaIds = DB::table('progres_moduls')
                    ->where('user_id', Auth::id())
                    ->where('sudah_baca', true)
                    ->pluck('materi_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            }
        }

        $babSelesaiIds = array_values(array_unique(array_map('intval', $babSelesaiIds)));
        $babSudahBacaIds = array_values(array_unique(array_merge(
            array_map('intval', $babSudahBacaIds),
            $babSelesaiIds
        )));

        return view('modul', compact('materis', 'babSelesaiIds', 'babSudahBacaIds'));
    }

    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        $user = Auth::user();

        $babSebelumnya = Materi::where('urutan_bab', '<', $materi->urutan_bab)
            ->orderBy('urutan_bab', 'desc')
            ->first();

        $babBerikutnya = Materi::where('urutan_bab', '>', $materi->urutan_bab)
            ->orderBy('urutan_bab', 'asc')
            ->first();

        $sudahBacaSebelumnya = false;
        $existingProgres = null;

        if ($user && Schema::hasTable('progres_moduls')) {
            $existingProgres = DB::table('progres_moduls')
                ->where('user_id', $user->id)
                ->where('materi_id', $materi->id)
                ->first();

            if ($existingProgres && (
                (Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($existingProgres->sudah_baca))
                || !empty($existingProgres->lulus)
            )) {
                $sudahBacaSebelumnya = true;
            }
        }

        if (!$sudahBacaSebelumnya && $user) {
            if (Schema::hasTable('progres_moduls')) {
                if ($existingProgres) {
                    $updateProgres = ['updated_at' => now()];
                    if (Schema::hasColumn('progres_moduls', 'sudah_baca')) {
                        $updateProgres['sudah_baca'] = true;
                    }
                    if (Schema::hasColumn('progres_moduls', 'dibaca_at')) {
                        $updateProgres['dibaca_at'] = now();
                    }
                    DB::table('progres_moduls')
                        ->where('id', $existingProgres->id)
                        ->update($updateProgres);
                } else {
                    $insertProgres = [
                        'user_id' => $user->id,
                        'materi_id' => $materi->id,
                    ];
                    if (Schema::hasColumn('progres_moduls', 'lulus')) {
                        $insertProgres['lulus'] = false;
                    }
                    if (Schema::hasColumn('progres_moduls', 'sudah_baca')) {
                        $insertProgres['sudah_baca'] = true;
                    }
                    if (Schema::hasColumn('progres_moduls', 'dibaca_at')) {
                        $insertProgres['dibaca_at'] = now();
                    }
                    if (Schema::hasColumn('progres_moduls', 'created_at')) {
                        $insertProgres['created_at'] = now();
                    }
                    if (Schema::hasColumn('progres_moduls', 'updated_at')) {
                        $insertProgres['updated_at'] = now();
                    }
                    DB::table('progres_moduls')->insert($insertProgres);
                }
            }

            $xpSebelum = Schema::hasColumn('users', 'xp')
                ? min(self::MAX_XP, max(0, (int) ($user->xp ?? 0)))
                : 0;
            $xpTerbaru = min(self::MAX_XP, $xpSebelum + self::XP_BACA_MODUL);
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
                XpRiwayat::catat(
                    (int) $user->id,
                    'modul',
                    $xpDidapat,
                    'Membaca modul Bab ' . $materi->urutan_bab . ': ' . $materi->judul_bab,
                    'modul:' . $materi->id,
                    (int) $materi->id
                );
            }
        }

        return view('moduldetail', compact('materi', 'babSebelumnya', 'babBerikutnya'));
    }
}