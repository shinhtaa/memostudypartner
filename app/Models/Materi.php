<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'urutan_bab',
        'judul_bab',
        'ringkasan',
        'isi_materi',
    ];
}