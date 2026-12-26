@extends('layouts.panel')

@section('isi_halaman')
    @php
        $userLogin = \Illuminate\Support\Facades\Auth::user();

        $babBacaIds = session('modul_sudah_baca_ids', []);
        $babBacaIds = is_array($babBacaIds) ? array_values(array_unique(array_map('intval', $babBacaIds))) : [];

        $babLulusIds = [];
        $nilaiPerBab = [];

        if ($userLogin && \Illuminate\Support\Facades\Schema::hasTable('progres_moduls')) {
            $rowsProgres = \Illuminate\Support\Facades\DB::table('progres_moduls')
                ->where('user_id', $userLogin->id)
                ->get();

            foreach ($rowsProgres as $row) {
                $idBabRow = (int) $row->materi_id;
                if (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($row->sudah_baca)) {
                    $babBacaIds[] = $idBabRow;
                }
                if (!empty($row->lulus)) {
                    $babLulusIds[] = $idBabRow;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'nilai') && isset($row->nilai)) {
                    $nilaiPerBab[$idBabRow] = (int) $row->nilai;
                } elseif (!empty($row->lulus)) {
                    $nilaiPerBab[$idBabRow] = 100;
                }
            }
        }

        $sessionLulus = session('kuis_bab_lulus_ids', []);
        if (is_array($sessionLulus)) {
            foreach ($sessionLulus as $idSess) {
                $idInt = (int) $idSess;
                $babLulusIds[] = $idInt;
                if (!isset($nilaiPerBab[$idInt])) {
                    $nilaiPerBab[$idInt] = 100;
                }
            }
        }

        $babBacaIds = array_values(array_unique($babBacaIds));
        $babLulusIds = array_values(array_unique($babLulusIds));

        $xpDariDb = ($userLogin && \Illuminate\Support\Facades\Schema::hasColumn('users', 'xp'))
            ? (int) ($userLogin->xp ?? 0)
            : 0;
        $xpDariComposer = (int) ($dashboardXp ?? 0);

        $xpEstimasiAktivitas = min(
            500,
            (count($babBacaIds) * 20) + (count($babLulusIds) * 50)
        );

        $xpTampil = min(500, max($xpDariDb, $xpDariComposer, $xpEstimasiAktivitas));

        if ($xpTampil >= 400) {
            $levelTampil = 5;
        } elseif ($xpTampil >= 300) {
            $levelTampil = 4;
        } elseif ($xpTampil >= 200) {
            $levelTampil = 3;
        } elseif ($xpTampil >= 100) {
            $levelTampil = 2;
        } else {
            $levelTampil = 1;
        }

        $jumlahBabLulusTampil = max((int) ($dashboardJumlahBabLulus ?? 0), count($babLulusIds));

        $daftarBabTampil = $dashboardDaftarBab ?? [];
        if (empty($daftarBabTampil) && \Illuminate\Support\Facades\Schema::hasTable('materis')) {
            $semuaBab = \App\Models\Materi::orderBy('urutan_bab', 'asc')->get();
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

                $daftarBabTampil[] = [
                    'bab' => $bab,
                    'status' => $status,
                    'nilai' => $nilaiPerBab[$idBab] ?? null,
                ];
            }
        }

        $totalNilaiHome = 0;
        $jumlahNilaiHome = 0;
        foreach ($daftarBabTampil as $itemNilai) {
            if (isset($itemNilai['nilai']) && $itemNilai['nilai'] !== null) {
                $totalNilaiHome += (int) $itemNilai['nilai'];
                $jumlahNilaiHome++;
            }
        }
        $rataRataNilaiHome = $jumlahNilaiHome > 0
            ? (int) round($totalNilaiHome / $jumlahNilaiHome)
            : null;

        $totalBabWajib = 4;
        $babTuntasEmpat = 0;
        foreach ($daftarBabTampil as $itemCek) {
            $babObjCek = $itemCek['bab'] ?? null;
            $urutanCek = (int) ($babObjCek->urutan_bab ?? 0);
            $idCek = (int) ($babObjCek->id ?? 0);
            $nilaiCek = $itemCek['nilai'] ?? null;

            if (
                $urutanCek >= 1 && $urutanCek <= 4
                && (($itemCek['status'] ?? '') === 'lulus')
                && ($nilaiCek === null || (int) $nilaiCek >= 100)
                && ($idCek > 0)
            ) {
                $babTuntasEmpat++;
            }
        }

        $persenLearningProgress = min(100, (int) round(($babTuntasEmpat / $totalBabWajib) * 100));

        $rekomendasiBab = null;
        foreach ($daftarBabTampil as $itemBab) {
            if (($itemBab['status'] ?? '') !== 'lulus') {
                $rekomendasiBab = $itemBab['bab'];
                break;
            }
        }

        $teksRekomendasiMemo = $rekomendasiBab
            ? "Syarat Memo {$babTuntasEmpat}/{$totalBabWajib} bab • Lanjut Bab {$rekomendasiBab->urutan_bab}: {$rekomendasiBab->judul_bab}"
            : "Syarat Memo 4/4 bab terpenuhi • Siap diskusi & evaluasi di Memo";

        $urlProgressMemo = Route::has('memo.progress')
            ? route('memo.progress')
            : (Route::has('progress.memo') ? route('progress.memo') : url('/progress-memo'));
        $urlNilai = Route::has('nilai') ? route('nilai') : url('/nilai');

        $xpHarianLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $xpHarianData = [0, 0, 0, 0, 0, 0, 0];

        if ($userLogin && \Illuminate\Support\Facades\Schema::hasTable('xp_riwayats')) {
            $awalMinggu = \Carbon\Carbon::now()->startOfWeek(\Carbon\Carbon::MONDAY)->startOfDay();
            $akhirMinggu = (clone $awalMinggu)->addDays(6)->endOfDay();

            $rowsXpMinggu = \Illuminate\Support\Facades\DB::table('xp_riwayats')
                ->where('user_id', $userLogin->id)
                ->where('xp', '>', 0)
                ->whereBetween('created_at', [$awalMinggu, $akhirMinggu])
                ->get(['xp', 'created_at']);

            foreach ($rowsXpMinggu as $rowXp) {
                $indeksHari = \Carbon\Carbon::parse($rowXp->created_at)->dayOfWeekIso - 1;
                if ($indeksHari >= 0 && $indeksHari <= 6) {
                    $xpHarianData[$indeksHari] += (int) $rowXp->xp;
                }
            }
        } elseif (!empty($dashboardXpHarian) && is_array($dashboardXpHarian)) {
            $xpHarianData = array_values(array_map(fn ($v) => max(0, (int) $v), array_slice($dashboardXpHarian, 0, 7)));
            while (count($xpHarianData) < 7) {
                $xpHarianData[] = 0;
            }
        }

        $barLabels = [];
        $barNilaiData = [];
        if (!empty($daftarBabTampil)) {
            foreach ($daftarBabTampil as $itemBar) {
                $babObj = $itemBar['bab'];
                $barLabels[] = 'Bab ' . ($babObj->urutan_bab ?? '');
                $barNilaiData[] = isset($itemBar['nilai']) && $itemBar['nilai'] !== null
                    ? max(0, min(100, (int) $itemBar['nilai']))
                    : 0;
            }
        } else {
            $barLabels = ['Bab 1', 'Bab 2', 'Bab 3', 'Bab 4'];
            $barNilaiData = [0, 0, 0, 0];
        }

        $jsonXpLabels = json_encode($xpHarianLabels);
        $jsonXpData = json_encode($xpHarianData);
        $jsonBarLabels = json_encode($barLabels);
        $jsonBarData = json_encode($barNilaiData);
    @endphp

    <style>
        .siswa-header-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .siswa-header-banner::after {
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
        .siswa-stat-card {
            position: relative;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .siswa-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.08);
        }
        .siswa-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .modern-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .modul-search-box {
            width: 100%;
            max-width: 280px;
        }
        .modul-search-box .form-control {
            height: 34px;
            font-size: 0.84rem;
            border-color: #e2e8f0;
        }
        .modul-search-box .form-control:focus {
            box-shadow: none;
            border-color: #94a3b8;
        }
        .modul-search-box .input-group-text {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
        }
        .pagination-bab-siswa .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-bab-siswa .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-bab-siswa .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Banner Siswa -->
    <div class="siswa-header-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Halo, {{ Auth::user()->name }}!</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ Route::has('modul') ? route('modul') : url('/modul') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-book-open me-1"></i> Buka Modul
            </a>
            <a href="{{ Route::has('memo') ? route('memo') : url('/memo') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                <i class="fas fa-robot me-1"></i> Ajari Memo
            </a>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Modern -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="siswa-stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">XP &amp; Level</div>
                        <h4 class="fw-bold mb-0 mt-1 text-dark">Level {{ $levelTampil }}</h4>
                        <span class="small text-muted">{{ $xpTampil }} XP terkumpul</span>
                    </div>
                    <div class="siswa-stat-icon" style="background-color: #eff6ff; color: #2563eb;">
                        <i class="fas fa-bolt"></i>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ Route::has('level') ? route('level') : url('/level') }}" class="text-decoration-none text-primary fw-semibold small stretched-link">
                        Detail Level
                    </a>
                    <i class="fas fa-arrow-right small text-primary"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="siswa-stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Modul Materi</div>
                        <h4 class="fw-bold mb-0 mt-1 text-dark">{{ $jumlahBabLulusTampil }} Bab</h4>
                        <span class="small text-muted">Selesai dipelajari</span>
                    </div>
                    <div class="siswa-stat-icon" style="background-color: #fefce8; color: #ca8a04;">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ Route::has('modul') ? route('modul') : url('/modul') }}" class="text-decoration-none text-dark fw-semibold small stretched-link">
                        Buka Daftar Modul
                    </a>
                    <i class="fas fa-arrow-right small text-muted"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="siswa-stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Nilai</div>
                        <h4 class="fw-bold mb-0 mt-1 text-dark">{{ $rataRataNilaiHome !== null ? $rataRataNilaiHome : '-' }}</h4>
                        <span class="small text-muted">Rata-rata kuis (KKM 100)</span>
                    </div>
                    <div class="siswa-stat-icon" style="background-color: #f0fdf4; color: #16a34a;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ $urlNilai }}" class="text-decoration-none text-success fw-semibold small stretched-link">
                        Lihat Rekap Nilai
                    </a>
                    <i class="fas fa-arrow-right small text-success"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="siswa-stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Progress Memo</div>
                        <h4 class="fw-bold mb-0 mt-1 text-dark">{{ $persenLearningProgress }}% Tuntas</h4>
                        <span class="small text-muted d-block" style="line-height: 1.4;">{{ $teksRekomendasiMemo }}</span>
                    </div>
                    <div class="siswa-stat-icon" style="background-color: #fef2f2; color: #dc2626;">
                        <i class="fas fa-robot"></i>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ $urlProgressMemo }}" class="text-decoration-none text-danger fw-semibold small stretched-link">
                        Lihat Progress Memo
                    </a>
                    <i class="fas fa-arrow-right small text-danger"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Grafik Perkembangan -->
    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <div class="modern-card h-100 overflow-hidden">
                <div class="bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-bold text-dark d-flex align-items-center">
                        <span>Grafik Perkembangan XP Harian</span>
                    </span>
                    <span class="badge bg-light text-muted border fw-normal px-2 py-1">Minggu Ini</span>
                </div>
                <div class="p-4">
                    <canvas id="myAreaChart"
                            width="100%"
                            height="42"
                            data-labels="{{ $jsonXpLabels }}"
                            data-values="{{ $jsonXpData }}"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="modern-card h-100 overflow-hidden">
                <div class="bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                    <span class="fw-bold text-dark d-flex align-items-center">
                        <span>Grafik Nilai Kuis per Bab</span>
                    </span>
                    <span class="badge bg-light text-muted border fw-normal px-2 py-1">Target 100</span>
                </div>
                <div class="p-4">
                    <canvas id="myBarChart"
                            width="100%"
                            height="42"
                            data-labels="{{ $jsonBarLabels }}"
                            data-values="{{ $jsonBarData }}"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Bab Materi -->
    <div class="modern-card mb-4 overflow-hidden">
        <div class="bg-white px-4 py-3 border-bottom d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
            <span class="fw-bold text-dark d-flex align-items-center">
                <span>Daftar Bab Materi Sejarah Kelas 11</span>
            </span>

            <div class="input-group modul-search-box">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text"
                       id="cariBabSiswaInput"
                       class="form-control"
                       placeholder="Cari bab lalu tekan Enter..."
                       aria-label="Cari bab lalu tekan Enter"
                       autocomplete="off">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabelBabSiswa" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 110px;">Urutan</th>
                            <th>Judul Bab Materi</th>
                            <th class="text-center" style="width: 90px;">KKM</th>
                            <th class="text-center" style="width: 185px;">Status Belajar</th>
                            <th class="text-center pe-4" style="width: 120px;">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($daftarBabTampil))
                            @foreach ($daftarBabTampil as $item)
                                @php
                                    $bab = $item['bab'];
                                    $status = $item['status'];
                                    $nilai = $item['nilai'];
                                @endphp
                                <tr class="baris-bab-siswa-item" data-cari-bab-siswa="Bab {{ $bab->urutan_bab }} {{ $bab->judul_bab }}">
                                    <td class="ps-4">
                                        <span class="badge {{ $status === 'terkunci' ? 'bg-secondary' : 'bg-dark' }}">
                                            Bab {{ $bab->urutan_bab }}
                                        </span>
                                    </td>
                                    <td class="fw-semibold {{ $status === 'terkunci' ? 'text-muted' : 'text-dark' }}">
                                        {{ $bab->judul_bab }}
                                    </td>
                                    <td class="text-center">100</td>
                                    <td class="text-center">
                                        @if ($status === 'lulus')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-1 rounded-pill">
                                                Selesai
                                            </span>
                                        @elseif ($status === 'terbuka')
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1 rounded-pill">
                                                Belum Dikerjakan
                                            </span>
                                        @else
                                            <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">
                                                <i class="fas fa-lock me-1 small"></i> Terkunci
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4 fw-semibold {{ $nilai !== null ? 'text-dark' : 'text-muted' }}">
                                        {{ $nilai !== null ? $nilai : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr class="baris-bab-siswa-item" data-cari-bab-siswa="Bab 1 Kolonialisme dan Imperialisme Barat di Indonesia">
                                <td class="ps-4"><span class="badge bg-dark">Bab 1</span></td>
                                <td class="fw-semibold text-dark">Kolonialisme dan Imperialisme Barat di Indonesia</td>
                                <td class="text-center">100</td>
                                <td class="text-center">
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1 rounded-pill">
                                        Belum Dikerjakan
                                    </span>
                                </td>
                                <td class="text-center pe-4 text-muted fw-semibold">-</td>
                            </tr>
                        @endif

                        <tr id="cariBabSiswaKosong" style="display: none;">
                            <td colspan="5" class="text-center text-muted py-4">
                                Tidak ada bab yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiBabSiswaWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiBabSiswa">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Bab Materi Siswa">
                <ul class="pagination pagination-bab-siswa mb-0 gap-1" id="daftarHalamanBabSiswa"></ul>
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perHalaman = 10;
            const inputCari = document.getElementById('cariBabSiswaInput');
            const barisKosong = document.getElementById('cariBabSiswaKosong');
            const semuaBaris = Array.from(document.querySelectorAll('#tabelBabSiswa tbody tr.baris-bab-siswa-item'));
            const wrapperPaginasi = document.getElementById('paginasiBabSiswaWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiBabSiswa');
            const daftarHalaman = document.getElementById('daftarHalamanBabSiswa');
            let halamanAktif = 1;

            function barisTersedia() {
                return semuaBaris.filter(function (tr) {
                    return tr.getAttribute('data-filtered-out') !== '1';
                });
            }

            function renderPaginasiBabSiswa() {
                const aktifBaris = barisTersedia();
                const totalData = aktifBaris.length;

                semuaBaris.forEach(function (tr) {
                    tr.style.display = 'none';
                });

                if (totalData === 0) {
                    if (wrapperPaginasi) {
                        wrapperPaginasi.style.setProperty('display', 'none', 'important');
                    }
                    if (barisKosong) {
                        barisKosong.style.display = semuaBaris.length > 0 ? '' : 'none';
                    }
                    return;
                }

                if (barisKosong) {
                    barisKosong.style.display = 'none';
                }

                const totalHalaman = Math.max(1, Math.ceil(totalData / perHalaman));
                if (halamanAktif > totalHalaman) {
                    halamanAktif = totalHalaman;
                }

                const mulaiIdx = (halamanAktif - 1) * perHalaman;
                const akhirIdx = Math.min(mulaiIdx + perHalaman, totalData);

                for (let i = mulaiIdx; i < akhirIdx; i++) {
                    aktifBaris[i].style.display = '';
                }

                if (wrapperPaginasi && infoPaginasi && daftarHalaman) {
                    wrapperPaginasi.style.setProperty('display', 'flex', 'important');
                    infoPaginasi.textContent = 'Menampilkan ' + (mulaiIdx + 1) + '–' + akhirIdx + ' dari ' + totalData + ' bab';

                    daftarHalaman.innerHTML = '';

                    const liPrev = document.createElement('li');
                    liPrev.className = 'page-item' + (halamanAktif === 1 ? ' disabled' : '');
                    const btnPrev = document.createElement('button');
                    btnPrev.type = 'button';
                    btnPrev.className = 'page-link';
                    btnPrev.textContent = 'Sebelumnya';
                    btnPrev.addEventListener('click', function () {
                        if (halamanAktif > 1) {
                            halamanAktif--;
                            renderPaginasiBabSiswa();
                        }
                    });
                    liPrev.appendChild(btnPrev);
                    daftarHalaman.appendChild(liPrev);

                    for (let p = 1; p <= totalHalaman; p++) {
                        const li = document.createElement('li');
                        li.className = 'page-item' + (p === halamanAktif ? ' active' : '');
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'page-link';
                        btn.textContent = String(p);
                        btn.addEventListener('click', function () {
                            halamanAktif = p;
                            renderPaginasiBabSiswa();
                        });
                        li.appendChild(btn);
                        daftarHalaman.appendChild(li);
                    }

                    const liNext = document.createElement('li');
                    liNext.className = 'page-item' + (halamanAktif === totalHalaman ? ' disabled' : '');
                    const btnNext = document.createElement('button');
                    btnNext.type = 'button';
                    btnNext.className = 'page-link';
                    btnNext.textContent = 'Berikutnya';
                    btnNext.addEventListener('click', function () {
                        if (halamanAktif < totalHalaman) {
                            halamanAktif++;
                            renderPaginasiBabSiswa();
                        }
                    });
                    liNext.appendChild(btnNext);
                    daftarHalaman.appendChild(liNext);
                }
            }

            if (inputCari) {
                function saringBabSiswa() {
                    const kata = inputCari.value.toLowerCase().trim();
                    semuaBaris.forEach(function (tr) {
                        const teks = (tr.getAttribute('data-cari-bab-siswa') || tr.textContent || '').toLowerCase();
                        const cocok = kata === '' || teks.includes(kata);
                        tr.setAttribute('data-filtered-out', cocok ? '0' : '1');
                    });
                    halamanAktif = 1;
                    renderPaginasiBabSiswa();
                }

                inputCari.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        saringBabSiswa();
                    }
                });
            }

            renderPaginasiBabSiswa();

            if (typeof Chart === 'undefined') return;

            function parseArrayAttr(raw, fallback) {
                try {
                    const parsed = JSON.parse(raw || '[]');
                    return Array.isArray(parsed) && parsed.length ? parsed : fallback;
                } catch (err) {
                    return fallback;
                }
            }

            setTimeout(function () {
                const areaCanvas = document.getElementById('myAreaChart');
                if (areaCanvas) {
                    const xpLabels = parseArrayAttr(areaCanvas.dataset.labels, ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']);
                    const xpValues = parseArrayAttr(areaCanvas.dataset.values, [0, 0, 0, 0, 0, 0, 0]);

                    const existingArea = Chart.instances ? Object.values(Chart.instances).find(function (c) {
                        return c.canvas === areaCanvas;
                    }) : null;
                    if (existingArea) {
                        existingArea.destroy();
                    }

                    new Chart(areaCanvas.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: xpLabels,
                            datasets: [{
                                label: 'XP',
                                lineTension: 0.3,
                                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                borderColor: 'rgba(37, 99, 235, 1)',
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(37, 99, 235, 1)',
                                pointBorderColor: '#ffffff',
                                pointHoverRadius: 5,
                                borderWidth: 2,
                                data: xpValues,
                            }],
                        },
                        options: {
                            scales: {
                                xAxes: [{
                                    gridLines: { display: false },
                                }],
                                yAxes: [{
                                    ticks: {
                                        min: 0,
                                        suggestedMax: 50,
                                        beginAtZero: true,
                                    },
                                    gridLines: { color: 'rgba(0, 0, 0, 0.06)' },
                                }],
                            },
                            legend: { display: false },
                        },
                    });
                }

                const barCanvas = document.getElementById('myBarChart');
                if (barCanvas) {
                    const barLabels = parseArrayAttr(barCanvas.dataset.labels, ['Bab 1', 'Bab 2', 'Bab 3', 'Bab 4']);
                    const barValues = parseArrayAttr(barCanvas.dataset.values, [0, 0, 0, 0]);

                    const existingBar = Chart.instances ? Object.values(Chart.instances).find(function (c) {
                        return c.canvas === barCanvas;
                    }) : null;
                    if (existingBar) {
                        existingBar.destroy();
                    }

                    new Chart(barCanvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: barLabels,
                            datasets: [{
                                label: 'Nilai',
                                backgroundColor: 'rgba(22, 163, 74, 0.85)',
                                borderColor: 'rgba(22, 163, 74, 1)',
                                borderWidth: 1,
                                data: barValues,
                            }],
                        },
                        options: {
                            scales: {
                                xAxes: [{
                                    gridLines: { display: false },
                                }],
                                yAxes: [{
                                    ticks: {
                                        min: 0,
                                        max: 100,
                                        beginAtZero: true,
                                    },
                                    gridLines: { color: 'rgba(0, 0, 0, 0.06)' },
                                }],
                            },
                            legend: { display: false },
                        },
                    });
                }
            }, 50);
        });
    </script>
@endsection