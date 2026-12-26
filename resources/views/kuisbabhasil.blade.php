@extends('layouts.panel')

@section('isi_halaman')
    @php
        $mode = $mode ?? 'normal';
        $subbabSalah = $subbabSalah ?? [];
        $salahPerSubbabBaru = $salahPerSubbabBaru ?? [];
        $detailHasil = $detailHasil ?? [];
        $xpDidapat = (int) ($xpDidapat ?? 0);
        $xpKuisUtama = \App\Http\Controllers\KuisBabController::XP_KUIS_UTAMA ?? 50;
        $xpRemedial = \App\Http\Controllers\KuisBabController::XP_REMEDIAL ?? 25;
        $maxXp = \App\Http\Controllers\KuisBabController::MAX_XP ?? 500;
        $totalSoal = $totalSoal ?? count($detailHasil);
        $jumlahBenar = $jumlahBenar ?? 0;
        $nilaiPersen = $nilaiPersen ?? 0;
        $nilaiAngka = $totalSoal > 0 ? (int) round(($jumlahBenar / $totalSoal) * 100) : (int) $nilaiPersen;
        $lulusSeratusPersen = $lulusSeratusPersen ?? false;

        $idMateriIni = isset($materi->id) ? (int) $materi->id : 0;
        if ($idMateriIni > 0) {
            if ($lulusSeratusPersen) {
                session()->forget("kuis_remedial_counts_{$idMateriIni}");
            } elseif (!empty($salahPerSubbabBaru)) {
                session(["kuis_remedial_counts_{$idMateriIni}" => $salahPerSubbabBaru]);
            }
        }

        $userHasil = \Illuminate\Support\Facades\Auth::user();
        $babBacaIdsHasil = array_map('intval', (array) session('modul_sudah_baca_ids', []));
        $babLulusIdsHasil = array_map('intval', (array) session('kuis_bab_lulus_ids', []));
        $nilaiMapHasil = [];

        foreach ($babLulusIdsHasil as $idLulusSess) {
            $nilaiMapHasil[$idLulusSess] = 100;
        }

        if ($lulusSeratusPersen && isset($materi->id)) {
            $babBacaIdsHasil[] = $idMateriIni;
            $babLulusIdsHasil[] = $idMateriIni;
            $nilaiMapHasil[$idMateriIni] = 100;
        }

        if ($userHasil && \Illuminate\Support\Facades\Schema::hasTable('progres_moduls')) {
            $rowsHasil = \Illuminate\Support\Facades\DB::table('progres_moduls')
                ->where('user_id', $userHasil->id)
                ->get();

            foreach ($rowsHasil as $rowH) {
                $idBabH = (int) $rowH->materi_id;
                if (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($rowH->sudah_baca)) {
                    $babBacaIdsHasil[] = $idBabH;
                }
                if (!empty($rowH->lulus)) {
                    $babBacaIdsHasil[] = $idBabH;
                    $babLulusIdsHasil[] = $idBabH;
                    $nilaiMapHasil[$idBabH] = (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'nilai') && isset($rowH->nilai))
                        ? (int) $rowH->nilai
                        : 100;
                }
            }
        }

        $babBacaIdsHasil = array_values(array_unique($babBacaIdsHasil));
        $babLulusIdsHasil = array_values(array_unique($babLulusIdsHasil));

        $babEmpatHasil = \Illuminate\Support\Facades\Schema::hasTable('materis')
            ? \App\Models\Materi::whereBetween('urutan_bab', [1, 4])->orderBy('urutan_bab', 'asc')->get()
            : collect();

        $tuntasEmpatHasil = 0;
        $babBelumEmpatHasil = [];

        foreach ($babEmpatHasil as $bEmpat) {
            $idE = (int) $bEmpat->id;
            $bacaOkE = in_array($idE, $babBacaIdsHasil, true);
            $nilaiE = $nilaiMapHasil[$idE] ?? null;
            $kuis100OkE = in_array($idE, $babLulusIdsHasil, true) && ($nilaiE === null || $nilaiE >= 100);

            if ($bacaOkE && $kuis100OkE) {
                $tuntasEmpatHasil++;
            } else {
                $babBelumEmpatHasil[] = 'Bab ' . ($bEmpat->urutan_bab ?? '?');
            }
        }

        $siapBukaMemo = ($babEmpatHasil->count() >= 4) && ($tuntasEmpatHasil >= 4);
        $urlModulHasil = Route::has('modul') ? route('modul') : url('/modul');
        $urlAjariMemo = Route::has('memo')
            ? route('memo', ['materi_id' => $materi->id])
            : url('/memo?materi_id=' . $materi->id);
        $urlRemedialHasil = Route::has('modul.kuis')
            ? route('modul.kuis', ['id' => $materi->id, 'mode' => 'remedial'])
            : url('/modul/' . $materi->id . '/kuis?mode=remedial');
    @endphp

    <style>
        .hasil-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .hasil-banner::after {
            content: '';
            position: absolute;
            right: -40px;
            top: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .hasil-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .skor-kotak {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            background-color: #f8fafc;
        }
        .item-soal-hasil {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            background-color: #ffffff;
        }
    </style>

    <!-- Header Hasil -->
    <div class="hasil-banner mt-4 mb-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                    Bab {{ $materi->urutan_bab }}
                </span>
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                    {{ $mode === 'remedial' ? 'Remedial' : 'Kuis Utama' }}
                </span>
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                    XP Didapat: +{{ $xpDidapat }} XP
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Hasil Kuis {{ $materi->judul_bab }}</h2>
        </div>
    </div>

    <!-- Ringkasan Skor & Langkah Selanjutnya -->
    <div class="hasil-card p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="skor-kotak">
                    <div class="text-muted small mb-1">Nilai Kamu</div>
                    <div class="fw-bold fs-3 text-dark">{{ $nilaiAngka }}</div>
                    <div class="small text-secondary">{{ $jumlahBenar }} benar dari {{ $totalSoal }} soal</div>
                </div>
            </div>

            <div class="col-md-8">
                @if ($lulusSeratusPersen)
                    <div class="fw-bold text-dark fs-6 mb-1">Lulus</div>
                    <p class="text-muted small mb-3">
                        Semua soal sudah terjawab benar.
                        @if ($xpDidapat > 0)
                            Kamu mendapatkan <strong>+{{ $xpDidapat }} XP</strong>.
                        @else
                            XP tambahan tidak diberikan (<strong>+0 XP</strong>) apabila bab ini sudah pernah lulus sebelumnya atau XP sudah mencapai batas maksimal ({{ $maxXp }} XP).
                        @endif
                        @if ($siapBukaMemo)
                            Seluruh bab sudah tuntas dibaca modul dan kuisnya, sekarang kamu bisa melakukan simulasi mengajar dengan Memo.
                        @else
                            Untuk membuka halaman <strong>Memo</strong>, baca dan selesaikan <strong>semua modul</strong>
                        @endif
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @if ($siapBukaMemo)
                            <a href="{{ $urlAjariMemo }}" class="btn btn-dark fw-semibold rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2">
                                <span>Ajari Memo</span>
                            </a>
                        @else
                            <a href="{{ $urlModulHasil }}" class="btn btn-dark fw-semibold rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2">
                                <span>Lanjut ke Modul Lainnya</span>
                            </a>
                        @endif
                    </div>
                @elseif (!empty($salahPerSubbabBaru))
                    <div class="fw-bold text-dark fs-6 mb-1">Belum Lulus — Perlu Remedial Subbab</div>
                    <p class="text-muted small mb-2">
                        Syarat lulus adalah <strong>semua jawaban benar</strong>.
                    </p>
                    <div class="d-flex flex-wrap gap-1.5 mb-3">
                        @foreach ($salahPerSubbabBaru as $sub => $jmlSalah)
                            <span class="badge bg-light text-dark border rounded-3 px-2.5 py-1.5">
                                Subbab {{ $sub }} ({{ $jmlSalah }} soal)
                            </span>
                        @endforeach
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ $urlRemedialHasil }}" class="btn btn-dark fw-semibold rounded-3 px-4 py-2">
                            Kerjakan Remedial
                        </a>
                        <a href="{{ url('/modul/' . $materi->id) }}" class="btn btn-light border fw-semibold rounded-3 px-3 py-2">
                            Baca Modul
                        </a>
                    </div>
                @else
                    <div class="fw-bold text-dark fs-6 mb-1">Belum Lulus (Semua Soal Harus Benar)</div>
                    <p class="text-muted small mb-3">
                        Masih ada soal yang belum tepat. Silakan coba kerjakan ulang.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ url('/modul/' . $materi->id . '/kuis') }}" class="btn btn-dark fw-semibold rounded-3 px-4 py-2">
                            Kerjakan Kuis
                        </a>
                        <a href="{{ url('/modul/' . $materi->id) }}" class="btn btn-light border fw-semibold rounded-3 px-3 py-2">
                            Baca Modul
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Jawaban -->
    <div class="hasil-card p-4 mb-5">
        <div class="fw-bold text-dark mb-3">Daftar Jawaban</div>

        @if (empty($detailHasil))
            <p class="text-muted small mb-0">Belum ada data jawaban.</p>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($detailHasil as $i => $item)
                    <div class="item-soal-hasil">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-dark rounded-3 px-2.5 py-1">No. {{ $i + 1 }}</span>
                                @if (!empty($item['subbab']))
                                    <span class="badge bg-light text-dark border rounded-3 px-2.5 py-1">Subbab {{ $item['subbab'] }}</span>
                                @endif
                                @if (!empty($item['tipe_soal']))
                                    <span class="badge bg-light text-secondary border rounded-3 px-2.5 py-1 text-capitalize">{{ $item['tipe_soal'] }}</span>
                                @endif
                            </div>

                            @if ($item['benar'])
                                <span class="badge bg-light text-success border border-success-subtle rounded-3 px-2.5 py-1">
                                    Benar
                                </span>
                            @else
                                <span class="badge bg-light text-danger border border-danger-subtle rounded-3 px-2.5 py-1">
                                    Salah
                                </span>
                            @endif
                        </div>

                        <div class="text-dark fw-medium mb-2" style="font-size: 0.95rem; line-height: 1.6;">
                            {{ $item['pertanyaan'] }}
                        </div>

                        <div class="small text-muted">
                            Jawabanmu: <strong class="text-dark">{{ $item['jawaban_siswa'] }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection