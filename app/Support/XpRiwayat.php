<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class XpRiwayat
{
    public static function catat(
        ?int $userId,
        string $sumber,
        int $xp,
        string $keterangan,
        string $kunci,
        ?int $materiId = null,
        ?int $memoSesiId = null
    ): bool {
        if (!$userId || $xp === 0 || !Schema::hasTable('xp_riwayats')) {
            return false;
        }

        $dibuat = DB::table('xp_riwayats')->insertOrIgnore([
            'user_id' => $userId,
            'sumber' => $sumber,
            'materi_id' => $materiId,
            'memo_sesi_id' => $memoSesiId,
            'xp' => $xp,
            'keterangan' => $keterangan,
            'kunci' => $kunci,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $dibuat > 0;
    }
}