@extends('layouts.panel')

@section('isi_halaman')
    <style>
        .admin-header-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .admin-header-banner::after {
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
        .stat-card {
            position: relative;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -8px rgba(0, 0, 0, 0.08);
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .stat-icon svg {
            width: 21px;
            height: 21px;
            stroke-width: 2;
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
        .pagination-modul-admin .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-modul-admin .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-modul-admin .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- 1. Spanduk Kepala Halaman -->
    <div class="admin-header-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Dasbor Pengelola</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.materi.create') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Bab</span>
            </a>
            <a href="{{ route('admin.soal.create') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Soal</span>
            </a>
        </div>
    </div>

    <!-- 2. Kartu Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Bab Materi</div>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $totalMateri }} <span class="fs-6 fw-normal text-muted">Bab</span></h2>
                    </div>
                    <div class="stat-icon bg-dark text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.materi.index') }}" class="text-decoration-none text-dark fw-semibold small stretched-link">
                        Kelola Bab Materi
                    </a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Total Bank Soal</div>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $totalSoal }} <span class="fs-6 fw-normal text-muted">Soal</span></h2>
                    </div>
                    <div class="stat-icon" style="background-color: #f1f5f9; color: #334155;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.soal.index') }}" class="text-decoration-none text-dark fw-semibold small stretched-link">
                        Kelola Bank Soal
                    </a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="stat-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px;">Siswa Terdaftar</div>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $totalSiswa }} <span class="fs-6 fw-normal text-muted">Siswa</span></h2>
                    </div>
                    <div class="stat-icon" style="background-color: #eff6ff; color: #2563eb;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                </div>
                <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.siswa.index') }}" class="text-decoration-none text-primary fw-semibold small stretched-link">
                        Lihat Data & Nilai Siswa
                    </a>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Ringkasan Daftar Modul Aktif -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px; border: 1px solid #e2e8f0 !important;">
        <div class="card-header bg-white py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                <span>Daftar Modul Bab Materi Aktif</span>
            </span>

            <!-- Kotak Pencarian di Kanan -->
            <div class="input-group modul-search-box">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text"
                       id="cariModulInput"
                       class="form-control"
                       placeholder="Cari bab lalu tekan Enter..."
                       aria-label="Cari bab lalu tekan Enter"
                       autocomplete="off">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelDaftarModul">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 100px;">Urutan</th>
                            <th>Judul Bab Materi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materiTerbaru as $materi)
                            <tr class="baris-modul-admin-item" data-cari-modul="Bab {{ $materi->urutan_bab }} {{ $materi->judul_bab }}">
                                <td class="ps-4"><span class="badge bg-dark">Bab {{ $materi->urutan_bab }}</span></td>
                                <td class="fw-semibold text-dark">{{ $materi->judul_bab }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    Belum ada bab materi yang ditambahkan. Klik <strong>+ Tambah Bab</strong> di atas untuk memulai.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="cariModulKosong" style="display: none;">
                            <td colspan="2" class="text-center text-muted py-4">
                                Tidak ada bab yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiModulAdminWrapper" style="display: none !important; border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">
            <div class="small text-muted" id="infoPaginasiModulAdmin">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Daftar Modul Aktif">
                <ul class="pagination pagination-modul-admin mb-0 gap-1" id="daftarHalamanModulAdmin"></ul>
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perHalaman = 10;
            const input = document.getElementById('cariModulInput');
            const barisKosong = document.getElementById('cariModulKosong');
            const semuaBaris = Array.from(document.querySelectorAll('#tabelDaftarModul tbody tr.baris-modul-admin-item'));
            const wrapperPaginasi = document.getElementById('paginasiModulAdminWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiModulAdmin');
            const daftarHalaman = document.getElementById('daftarHalamanModulAdmin');
            let halamanAktif = 1;

            function barisTersedia() {
                return semuaBaris.filter(function (tr) {
                    return tr.getAttribute('data-filtered-out') !== '1';
                });
            }

            function renderPaginasiModulAdmin() {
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
                            renderPaginasiModulAdmin();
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
                            renderPaginasiModulAdmin();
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
                            renderPaginasiModulAdmin();
                        }
                    });
                    liNext.appendChild(btnNext);
                    daftarHalaman.appendChild(liNext);
                }
            }

            if (input) {
                function saring() {
                    const kata = input.value.toLowerCase().trim();
                    semuaBaris.forEach(function (tr) {
                        const teks = (tr.getAttribute('data-cari-modul') || tr.textContent || '').toLowerCase();
                        const cocok = kata === '' || teks.includes(kata);
                        tr.setAttribute('data-filtered-out', cocok ? '0' : '1');
                    });
                    halamanAktif = 1;
                    renderPaginasiModulAdmin();
                }

                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        saring();
                    }
                });
            }

            renderPaginasiModulAdmin();
        });
    </script>
@endsection