@extends('layouts.panel')

@section('isi_halaman')
    <style>
        .modul-header-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .modul-header-banner::after {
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
        .modul-syarat-memo {
            border: 1px solid #e2e8f0;
            border-left: 4px solid #212529;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .modul-syarat-memo p {
            text-align: justify;
        }
        .modul-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }
        .modul-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 22px -10px rgba(15, 23, 42, 0.12);
        }
        .modul-badge-bab {
            background-color: #212529;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .modul-xp-pill {
            background-color: #f8fafc;
            color: #334155;
            border: 1px solid #e2e8f0;
            font-size: 0.76rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .modul-filter-box .form-control:focus {
            border-color: #212529;
            box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.12);
        }
    </style>

    @php
        $daftarMateri = $materis ?? collect();
        $kataKunci = request('q');

        $kumpulanSelesai = collect($babSelesaiIds ?? [])
            ->map(fn ($id) => (int) $id)
            ->all();

        $kumpulanSudahBaca = collect($babSudahBacaIds ?? [])
            ->map(fn ($id) => (int) $id)
            ->all();

        $nilaiMapModul = [];
        $sessionLulusModul = array_map('intval', (array) session('kuis_bab_lulus_ids', []));
        foreach ($sessionLulusModul as $idSessModul) {
            $kumpulanSelesai[] = $idSessModul;
            $kumpulanSudahBaca[] = $idSessModul;
            $nilaiMapModul[$idSessModul] = 100;
        }

        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Schema::hasTable('progres_moduls')) {
            $userId = \Illuminate\Support\Facades\Auth::id();

            $rowsProgresModul = \Illuminate\Support\Facades\DB::table('progres_moduls')
                ->where('user_id', $userId)
                ->get();

            foreach ($rowsProgresModul as $rowModul) {
                $idBabM = (int) $rowModul->materi_id;
                $nilaiM = (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'nilai') && isset($rowModul->nilai))
                    ? (int) $rowModul->nilai
                    : (!empty($rowModul->lulus) ? 100 : null);

                if ($nilaiM !== null) {
                    $nilaiMapModul[$idBabM] = $nilaiM;
                }

                if (!empty($rowModul->lulus)) {
                    $kumpulanSelesai[] = $idBabM;
                    $kumpulanSudahBaca[] = $idBabM;
                }

                if (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($rowModul->sudah_baca)) {
                    $kumpulanSudahBaca[] = $idBabM;
                }
            }
        }

        $babSelesaiIds = array_values(array_unique($kumpulanSelesai));
        $babSudahBacaIds = array_values(array_unique(array_merge($kumpulanSudahBaca, $babSelesaiIds)));

        $babEmpatWajib = $daftarMateri->filter(function ($item) {
            $urutan = (int) ($item->urutan_bab ?? 0);
            return $urutan >= 1 && $urutan <= 4;
        })->sortBy('urutan_bab')->values();

        if ($babEmpatWajib->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('materis')) {
            $babEmpatWajib = \App\Models\Materi::whereBetween('urutan_bab', [1, 4])
                ->orderBy('urutan_bab', 'asc')
                ->get();
        }

        $statusEmpatBab = [];
        $jumlahBabEmpatTuntas = 0;
        $detailKurangBab = [];

        foreach ($babEmpatWajib as $babWajib) {
            $idWajib = (int) $babWajib->id;
            $urutanWajib = (int) ($babWajib->urutan_bab ?? 0);
            $bacaOk = in_array($idWajib, $babSudahBacaIds, true);
            $nilaiWajib = $nilaiMapModul[$idWajib] ?? null;
            $kuis100Ok = in_array($idWajib, $sessionLulusModul, true)
                || (in_array($idWajib, $babSelesaiIds, true) && ($nilaiWajib === null || $nilaiWajib >= 100));

            $tuntasBab = $bacaOk && $kuis100Ok;
            if ($tuntasBab) {
                $jumlahBabEmpatTuntas++;
            } else {
                $alasan = [];
                if (!$bacaOk) {
                    $alasan[] = 'belum baca modul';
                }
                if (!$kuis100Ok) {
                    $alasan[] = 'kuis belum 100%';
                }
                $detailKurangBab[] = "Bab {$urutanWajib} (" . implode(' & ', $alasan) . ")";
            }

            $statusEmpatBab[] = [
                'urutan' => $urutanWajib,
                'baca_ok' => $bacaOk,
                'kuis_100_ok' => $kuis100Ok,
                'tuntas' => $tuntasBab,
            ];
        }

        $totalWajibMemo = 4;
        $memoSudahTerbuka = ($babEmpatWajib->count() >= 4) && ($jumlahBabEmpatTuntas >= 4);
        $pesanPeringatanMemo = session('warning');
        if (empty($pesanPeringatanMemo) && request()->boolean('memo_terkunci') && !empty($detailKurangBab)) {
            $pesanPeringatanMemo = 'Menu Memo terkunci. Baca dan selesaikan semua kuis terlebih dahulu untuk membuka menu Memo. — masih kurang: ' . implode(', ', $detailKurangBab) . '.';
        }
    @endphp

    <!-- 1. Spanduk Kepala Halaman -->
    <div class="modul-header-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Modul Pembelajaran Sejarah</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ Route::has('home') ? route('home') : url('/home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dasbor
            </a>
        </div>
    </div>

    @if (!empty($pesanPeringatanMemo))
        <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4 d-flex align-items-start gap-2">
            <i class="fas fa-lock text-warning-emphasis mt-1"></i>
            <div style="text-align: justify; line-height: 1.55;">{{ $pesanPeringatanMemo }}</div>
        </div>
    @endif

    <!-- 3. Daftar Kartu Bab Modul -->
    <div class="row g-3 mb-4">
        @forelse ($daftarMateri as $materi)
            @php
                $idMateri = (int) $materi->id;
                $isSelesai = in_array($idMateri, $babSelesaiIds, true);
                $isSudahBaca = in_array($idMateri, $babSudahBacaIds, true);
                $remedialSess = session("kuis_remedial_counts_{$idMateri}", []);
                $adaRemedial = !$isSelesai && is_array($remedialSess) && !empty($remedialSess);
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="modul-card h-100 d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                            <span class="modul-badge-bab">
                                <span>Bab {{ $materi->urutan_bab }}</span>
                            </span>

                            @if ($isSelesai)
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1">
                                    Selesai
                                </span>
                            @elseif ($adaRemedial)
                                <span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2 py-1">
                                    Perlu Remedial
                                </span>
                            @elseif ($isSudahBaca)
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-2 py-1">
                                    +20 XP Diraih
                                </span>
                            @else
                                <span class="modul-xp-pill">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                    </svg>
                                    <span>+20 XP</span>
                                </span>
                            @endif
                        </div>

                        <h5 class="fw-bold text-dark mb-2" style="line-height: 1.35;">
                            {{ $materi->judul_bab }}
                        </h5>

                        <p class="text-muted mb-4" style="font-size: 0.86rem; line-height: 1.6;">
                            {{ $materi->ringkasan }}
                        </p>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                        <span class="text-muted small">
                            @if ($isSelesai)
                                Tuntas dipelajari
                            @elseif ($adaRemedial)
                                Ada subbab remedial
                            @elseif ($isSudahBaca)
                                +20 XP diraih • Belum kuis
                            @else
                                Siap dipelajari
                            @endif
                        </span>

                        <a href="{{ Route::has('modul.detail') ? route('modul.detail', $materi->id) : (Route::has('modul.show') ? route('modul.show', $materi->id) : '#') }}"
                           class="btn btn-sm btn-dark px-3 rounded-3 d-inline-flex align-items-center gap-1 fw-semibold">
                            <span>{{ $isSelesai ? 'Ulangi Materi' : ($adaRemedial || $isSudahBaca ? 'Lanjut Belajar' : 'Mulai Belajar') }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="modul-card p-5 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light text-muted mb-3" style="width: 48px; height: 48px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Belum ada bab modul ditemukan</h6>
                    <p class="text-muted small mb-0">
                        @if (!empty($kataKunci))
                            Tidak ada bab yang cocok dengan kata kunci "<strong>{{ $kataKunci }}</strong>".
                        @else
                            Modul bab materi belum tersedia saat ini.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>
@endsection