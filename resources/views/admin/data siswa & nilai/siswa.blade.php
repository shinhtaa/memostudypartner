@extends('layouts.panel')

@section('isi_halaman')
    @php
        $keyword = $keyword ?? '';
        $kkm = $kkm ?? 100;
        $totalSiswa = method_exists($rekapSiswa, 'total') ? $rekapSiswa->total() : $rekapSiswa->count();

        $resolveAvatarSiswa = function ($siswa, $item) {
            $kandidat = [
                data_get($siswa, 'foto'),
                data_get($item, 'foto'),
                data_get($item, 'avatar_url'),
                data_get($item, 'foto_url'),
                data_get($siswa, 'avatar_url'),
                data_get($siswa, 'foto_url'),
                data_get($siswa, 'avatar'),
                data_get($siswa, 'photo'),
                data_get($siswa, 'profile_photo_path'),
            ];

            foreach ($kandidat as $raw) {
                if (!is_string($raw) || trim($raw) === '') {
                    continue;
                }
                $val = trim($raw);
                if (preg_match('/^(https?:\/\/|data:image\/)/i', $val)) {
                    return $val;
                }
                $bersih = ltrim($val, '/');
                if (str_starts_with($bersih, 'storage/')) {
                    return asset($bersih);
                }
                if (str_starts_with($bersih, 'public/')) {
                    return asset('storage/' . substr($bersih, 7));
                }
                return asset('storage/' . $bersih);
            }

            return null;
        };
    @endphp

    <style>
        .admin-page-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .admin-page-banner::after {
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
        .modern-table-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
        .avatar-wrapper {
            position: relative;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
        }
        .avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #212529;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            display: block;
        }
        .modal-avatar-img {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.25);
            background: #343a40;
            flex-shrink: 0;
        }
        .pagination-siswa .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-siswa .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-siswa .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Banner -->
    <div class="admin-page-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Data &amp; Nilai Siswa</h2>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dasbor
            </a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Data & Nilai Siswa -->
    <div class="modern-table-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="fw-bold text-dark">Daftar Siswa Terdaftar</span>
            <span class="badge bg-dark bg-opacity-10 text-dark border border-dark-subtle px-3 py-1 rounded-pill fw-semibold">
                Total: {{ $totalSiswa }} Siswa
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelDataSiswa">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-center" style="width: 65px;">No</th>
                            <th>Nama Siswa</th>
                            <th>Alamat Email</th>
                            <th style="width: 145px;" class="text-center">Rata-rata Nilai</th>
                            <th style="width: 135px;" class="text-center">Bergabung</th>
                            <th style="width: 170px;" class="text-center">Level &amp; XP</th>
                            <th style="width: 120px;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapSiswa as $index => $item)
                            @php
                                $siswa = $item['model'];
                                $modalId = 'detailNilaiSiswa' . $siswa->id;
                                $avatarUrl = $resolveAvatarSiswa($siswa, $item);
                                $inisial = strtoupper(substr((string) ($siswa->name ?? 'S'), 0, 1));
                            @endphp
                            <tr class="baris-siswa-item">
                                <td class="ps-4 text-center fw-semibold text-muted nomor-urut-siswa">{{ $index + 1 }}</td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-wrapper">
                                            @if ($avatarUrl)
                                                <img src="{{ $avatarUrl }}"
                                                     alt="Foto {{ $siswa->name }}"
                                                     class="avatar-img"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                                <div class="avatar-circle" style="display: none;">
                                                    {{ $inisial }}
                                                </div>
                                            @else
                                                <div class="avatar-circle">
                                                    {{ $inisial }}
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $siswa->name }}</div>
                                            <div class="small text-muted">
                                                Lulus: {{ $item['jumlah_bab_lulus'] }}/{{ $item['total_bab'] }} bab
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-muted">{{ $siswa->email }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-1 rounded-pill fw-bold">
                                        {{ $item['rata_rata_nilai'] }}/100
                                    </span>
                                </td>
                                <td class="text-center small text-muted">
                                    {{ optional($siswa->created_at)->format('d M Y') ?? '-' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark px-3 py-1 rounded-pill">
                                        Lv. {{ $item['level'] }} • {{ $item['xp'] }} XP
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-dark rounded-3"
                                        data-bs-toggle="modal"
                                        data-bs-target="#{{ $modalId }}">
                                        <i class="fas fa-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fas fa-users-slash fa-2x mb-2 text-secondary opacity-50"></i>
                                    <p class="mb-0">Belum ada akun siswa yang mendaftar di sistem.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiSiswaWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiSiswa">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Data Siswa">
                <ul class="pagination pagination-siswa mb-0 gap-1" id="daftarHalamanSiswa"></ul>
            </nav>
        </div>
    </div>

    <!-- Modal Detail Nilai & Progres Siswa -->
    @foreach ($rekapSiswa as $item)
        @php
            $siswa = $item['model'];
            $modalId = 'detailNilaiSiswa' . $siswa->id;
            $avatarUrl = $resolveAvatarSiswa($siswa, $item);
            $inisial = strtoupper(substr((string) ($siswa->name ?? 'S'), 0, 1));
        @endphp
        <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header bg-dark text-white rounded-top-4">
                        <div class="d-flex align-items-center gap-3">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}"
                                     alt="Foto {{ $siswa->name }}"
                                     class="modal-avatar-img"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                <div class="avatar-circle" style="display: none; width: 46px; height: 46px; background: rgba(255,255,255,0.14);">
                                    {{ $inisial }}
                                </div>
                            @else
                                <div class="avatar-circle" style="width: 46px; height: 46px; background: rgba(255,255,255,0.14);">
                                    {{ $inisial }}
                                </div>
                            @endif
                            <div>
                                <h5 class="modal-title fw-bold mb-0">{{ $siswa->name }}</h5>
                                <small class="text-white-50">
                                    {{ $siswa->email }} • Lv. {{ $item['level'] }} ({{ $item['xp'] }}/500 XP)
                                </small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="small text-muted">Rata-rata 4 Bab</div>
                                    <div class="fs-5 fw-bold text-dark">
                                        {{ $item['rata_rata_nilai'] }}/100
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="small text-muted">Skor Siswa / Memo AI</div>
                                    <div class="fs-6 fw-bold text-dark">
                                        {{ $item['skor_memo_siswa'] !== null ? $item['skor_memo_siswa'] : '-' }}
                                        /
                                        {{ $item['skor_memo_ai'] !== null ? $item['skor_memo_ai'] : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="small text-muted">Bab Lemah Memo</div>
                                    <div class="fs-6 fw-bold text-dark">
                                        {{ $item['bab_lemah'] ?: '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-2">Rincian Nilai Bab 1–4</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Bab</th>
                                        <th class="text-center" style="width: 110px;">Nilai</th>
                                        <th class="text-center" style="width: 190px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($item['detail_bab'] as $babItem)
                                        <tr>
                                            <td>
                                                <strong>Bab {{ $babItem['urutan_bab'] }}:</strong> {{ $babItem['judul_bab'] }}
                                            </td>
                                            <td class="text-center fw-bold">
                                                {{ $babItem['nilai'] !== null ? $babItem['nilai'] : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @if ($babItem['sudah_lulus'])
                                                    <span class="badge bg-success-subtle text-success border">
                                                        {{ $babItem['status_label'] }}
                                                    </span>
                                                @elseif ($babItem['nilai'] !== null)
                                                    <span class="badge bg-warning-subtle text-dark border">
                                                        {{ $babItem['status_label'] }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary-subtle text-secondary border">
                                                        {{ $babItem['status_label'] }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada data bab.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                        <button type="button" class="btn btn-dark rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perHalaman = 10;
            const semuaBaris = Array.from(document.querySelectorAll('#tabelDataSiswa tbody tr.baris-siswa-item'));
            const wrapperPaginasi = document.getElementById('paginasiSiswaWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiSiswa');
            const daftarHalaman = document.getElementById('daftarHalamanSiswa');
            let halamanAktif = 1;

            function barisTersedia() {
                return semuaBaris.filter(function (tr) {
                    return tr.getAttribute('data-filtered-out') !== '1';
                });
            }

            function renderPaginasi() {
                const aktifBaris = barisTersedia();
                const totalData = aktifBaris.length;

                semuaBaris.forEach(function (tr) {
                    tr.style.display = 'none';
                });

                if (totalData === 0) {
                    if (wrapperPaginasi) {
                        wrapperPaginasi.style.setProperty('display', 'none', 'important');
                    }
                    return;
                }

                const totalHalaman = Math.max(1, Math.ceil(totalData / perHalaman));
                if (halamanAktif > totalHalaman) {
                    halamanAktif = totalHalaman;
                }

                const mulaiIdx = (halamanAktif - 1) * perHalaman;
                const akhirIdx = Math.min(mulaiIdx + perHalaman, totalData);

                for (let i = mulaiIdx; i < akhirIdx; i++) {
                    const tr = aktifBaris[i];
                    tr.style.display = '';
                    const selNo = tr.querySelector('.nomor-urut-siswa');
                    if (selNo) {
                        selNo.textContent = String(i + 1);
                    }
                }

                if (wrapperPaginasi && infoPaginasi && daftarHalaman) {
                    wrapperPaginasi.style.setProperty('display', 'flex', 'important');
                    infoPaginasi.textContent = 'Menampilkan ' + (mulaiIdx + 1) + '–' + akhirIdx + ' dari ' + totalData + ' siswa';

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
                            renderPaginasi();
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
                            renderPaginasi();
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
                            renderPaginasi();
                        }
                    });
                    liNext.appendChild(btnNext);
                    daftarHalaman.appendChild(liNext);
                }
            }

            const searchInput = document.getElementById('globalNavbarSearch');
            const searchForm = document.getElementById('navbarSearchForm');
            if (searchInput && searchForm) {
                searchForm.addEventListener('submit', function () {
                    const q = searchInput.value.toLowerCase().trim();
                    semuaBaris.forEach(function (tr) {
                        const cocok = q === '' || tr.textContent.toLowerCase().includes(q);
                        tr.setAttribute('data-filtered-out', cocok ? '0' : '1');
                    });
                    halamanAktif = 1;
                    renderPaginasi();
                });
            }

            renderPaginasi();
        });
    </script>
@endsection