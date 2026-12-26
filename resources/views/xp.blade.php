@extends('layouts.panel')

@section('isi_halaman')
    @php
        $userLogin = \Illuminate\Support\Facades\Auth::user();
        $xpDbAman = ($userLogin && \Illuminate\Support\Facades\Schema::hasColumn('users', 'xp'))
            ? min(500, max(0, (int) ($userLogin->xp ?? 0)))
            : 0;

        $xpTampil = isset($totalXp) ? min(500, max(0, (int) $totalXp)) : $xpDbAman;
        if ($xpDbAman > 0 && $xpTampil === 0) {
            $xpTampil = $xpDbAman;
        }

        $maxXpTampil = isset($maxXp) ? (int) $maxXp : 500;
        $persenMaxXpTampil = min(100, max(0, (int) round(($xpTampil / max(1, $maxXpTampil)) * 100)));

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

        $xpBacaTampil = isset($xpBacaTotal) ? (int) $xpBacaTotal : 0;
        $xpKuisTampil = isset($xpKuisTotal) ? (int) $xpKuisTotal : 0;
        $xpMemoTampil = isset($xpMemoTotal) ? (int) $xpMemoTotal : 0;
        $riwayatXpTampil = $riwayatXp ?? collect();

        $labelSumber = [
            'modul' => ['Baca Modul', 'bg-warning-subtle text-dark border border-warning-subtle'],
            'kuis' => ['Kuis', 'bg-success-subtle text-success border border-success-subtle'],
            'remedial' => ['Remedial', 'bg-primary-subtle text-primary border border-primary-subtle'],
            'memo' => ['Sesi Memo', 'bg-danger-subtle text-danger border border-danger-subtle'],
            'penyesuaian' => ['Penyesuaian', 'bg-secondary-subtle text-secondary border border-secondary-subtle'],
        ];
    @endphp

    <style>
        .xp-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .xp-banner::after {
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
        .xp-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .xp-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .xp-search-box {
            width: 100%;
            max-width: 280px;
        }
        .xp-search-box .form-control {
            height: 34px;
            font-size: 0.84rem;
            border-color: #e2e8f0;
        }
        .xp-search-box .form-control:focus {
            box-shadow: none;
            border-color: #94a3b8;
        }
        .xp-search-box .input-group-text {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
        }
        #tabelRiwayatXp th.kolom-xp,
        #tabelRiwayatXp td.kolom-xp {
            min-width: 115px;
            width: 120px;
            white-space: nowrap;
        }
        .pagination-xp-siswa .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-xp-siswa .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-xp-siswa .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Halaman XP -->
    <div class="xp-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Pengalaman Belajar (XP)</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali Ke Dasbor
            </a>
        </div>
    </div>

    <!-- Ringkasan Total XP & Progress Bar -->
    <div class="xp-card p-4 mb-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
            <div>
                <span class="text-muted small fw-semibold text-uppercase">Total XP Terkumpul</span>
                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $xpTampil }} / {{ $maxXpTampil }} XP</h3>
            </div>
            <span class="badge bg-dark px-3 py-2 rounded-pill">
                Level {{ $levelTampil }} • {{ $persenMaxXpTampil }}% dari {{ $maxXpTampil }} XP
            </span>
        </div>

        <div class="progress rounded-pill mt-3" style="height: 12px; background-color: #e2e8f0;">
            <div class="progress-bar bg-dark rounded-pill js-progress-bar"
                 role="progressbar"
                 data-persen="{{ $persenMaxXpTampil }}"
                 aria-valuenow="{{ $persenMaxXpTampil }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>

        <div class="d-flex justify-content-between text-muted small mt-2">
            <span>XP saat ini: {{ $xpTampil }} XP</span>
            <span>
                @if ($xpTampil >= $maxXpTampil)
                    Batas {{ $maxXpTampil }} XP tercapai
                @else
                    Sisa {{ $maxXpTampil - $xpTampil }} XP menuju {{ $maxXpTampil }} XP
                @endif
            </span>
        </div>
    </div>

    <!-- 3 Kartu Rincian Sumber XP -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="xp-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Baca Modul</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">+{{ $xpBacaTampil }} XP</h4>
                    </div>
                    <div class="xp-icon-box" style="background-color: #fefce8; color: #ca8a04;">
                        <i class="fas fa-book-open"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    +20 XP per bab saat pertama kali membuka dan mempelajari modul.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="xp-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Kuis & Remedial</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">+{{ $xpKuisTampil }} XP</h4>
                    </div>
                    <div class="xp-icon-box" style="background-color: #f0fdf4; color: #16a34a;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    +50 XP lulus kuis utama (100% benar) atau +25 XP lulus remedial per bab.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="xp-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Sesi Memo</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">+{{ $xpMemoTampil }} XP</h4>
                    </div>
                    <div class="xp-icon-box" style="background-color: #fef2f2; color: #dc2626;">
                        <i class="fas fa-robot"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    0–50 XP per sesi sesuai kualitas penjelasan dan cakupan bab saat End Chat.
                </p>
            </div>
        </div>
    </div>

    <!-- Riwayat XP -->
    <div class="xp-card overflow-hidden mb-4">
        <div class="px-4 py-3 border-bottom bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <span class="fw-bold text-dark">
                <i class="me-2 text-secondary"></i>Riwayat XP
            </span>

            <!-- Kotak Pencarian di Kanan -->
            <div class="input-group xp-search-box">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text"
                       id="cariRiwayatXpInput"
                       class="form-control"
                       placeholder="Cari riwayat lalu tekan Enter..."
                       aria-label="Cari riwayat lalu tekan Enter"
                       autocomplete="off">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelRiwayatXp">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Waktu</th>
                            <th>Sumber</th>
                            <th>Keterangan</th>
                            <th class="text-end pe-4 kolom-xp">XP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatXpTampil as $r)
                            @php
                                $info = $labelSumber[$r->sumber] ?? [ucfirst($r->sumber), 'bg-light text-dark border'];
                                $teksXp = ($r->xp >= 0 ? '+' : '') . $r->xp . ' XP';
                                $waktuFmt = $r->waktu->format('d M Y • H:i');
                            @endphp
                            <tr class="baris-riwayat-xp-item"
                                data-cari-xp="{{ $waktuFmt }} {{ $info[0] }} {{ $r->keterangan }} {{ $teksXp }}">
                                <td class="ps-4 small text-muted text-nowrap">{{ $waktuFmt }}</td>
                                <td><span class="badge {{ $info[1] }}">{{ $info[0] }}</span></td>
                                <td class="text-dark">{{ $r->keterangan }}</td>
                                <td class="text-end pe-4 fw-bold kolom-xp {{ $r->xp >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $teksXp }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada riwayat XP. Baca modul, kerjakan kuis, atau ajari Memo untuk mulai mengumpulkan XP.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="cariRiwayatXpKosong" style="display: none;">
                            <td colspan="4" class="text-center text-muted py-4">
                                Tidak ada riwayat XP yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiRiwayatXpWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiRiwayatXp">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Riwayat XP">
                <ul class="pagination pagination-xp-siswa mb-0 gap-1" id="daftarHalamanRiwayatXp"></ul>
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-progress-bar').forEach(function (bar) {
                const nilai = Math.min(100, Math.max(0, Number(bar.dataset.persen || 0)));
                bar.style.width = nilai + '%';
            });

            const perHalaman = 10;
            const inputCari = document.getElementById('cariRiwayatXpInput');
            const barisKosong = document.getElementById('cariRiwayatXpKosong');
            const semuaBaris = Array.from(document.querySelectorAll('#tabelRiwayatXp tbody tr.baris-riwayat-xp-item'));
            const wrapperPaginasi = document.getElementById('paginasiRiwayatXpWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiRiwayatXp');
            const daftarHalaman = document.getElementById('daftarHalamanRiwayatXp');
            let halamanAktif = 1;

            function barisTersedia() {
                return semuaBaris.filter(function (tr) {
                    return tr.getAttribute('data-filtered-out') !== '1';
                });
            }

            function renderPaginasiRiwayatXp() {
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
                    infoPaginasi.textContent = 'Menampilkan ' + (mulaiIdx + 1) + '–' + akhirIdx + ' dari ' + totalData + ' riwayat';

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
                            renderPaginasiRiwayatXp();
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
                            renderPaginasiRiwayatXp();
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
                            renderPaginasiRiwayatXp();
                        }
                    });
                    liNext.appendChild(btnNext);
                    daftarHalaman.appendChild(liNext);
                }
            }

            if (inputCari) {
                function saringRiwayatXp() {
                    const kata = inputCari.value.toLowerCase().trim();
                    semuaBaris.forEach(function (tr) {
                        const teks = (tr.getAttribute('data-cari-xp') || tr.textContent || '').toLowerCase();
                        const cocok = kata === '' || teks.includes(kata);
                        tr.setAttribute('data-filtered-out', cocok ? '0' : '1');
                    });
                    halamanAktif = 1;
                    renderPaginasiRiwayatXp();
                }

                inputCari.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        saringRiwayatXp();
                    }
                });
            }

            renderPaginasiRiwayatXp();
        });
    </script>
@endsection