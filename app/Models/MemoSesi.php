<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoSesi extends Model
{
    protected $table = 'memo_sesis';

    protected $fillable = [
        'user_id',
        'status',
        'mulai_at',
        'selesai_at',
        'durasi_detik',
        'skor_siswa',
        'skor_memo',
        'xp',
        'evaluasi',
    ];

    protected $casts = [
        'evaluasi' => 'array',
        'mulai_at' => 'datetime',
        'selesai_at' => 'datetime',
    ];

    public function pesans()
    {
        return $this->hasMany(MemoPesan::class, 'memo_sesi_id');
    }
}