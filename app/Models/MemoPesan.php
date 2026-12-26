<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemoPesan extends Model
{
    protected $table = 'memo_pesans';

    protected $fillable = [
        'memo_sesi_id',
        'pengirim',
        'teks',
        'label_bab',
    ];

    public function sesi()
    {
        return $this->belongsTo(MemoSesi::class, 'memo_sesi_id');
    }
}