@extends('layouts.panel')

@section('isi_halaman')
    <style>
        .nilai-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .nilai-banner::after {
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
        .nilai-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .nilai-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .nilai-search-box {
            width: 100%;
            max-width: 280px;
        }
        .nilai-search-box .form-control {
            height: 34px;
            font-size: 0.84rem;
            border-color: #e2e8f0;
        }
        .nilai-search-box .form-control:focus {
            box-shadow: none;
            border-color: #94a3b8;
        }
        .nilai-search-box .input-group-text {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #64748b;
        }
        .pagination-nilai-siswa .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-nilai-siswa .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-nilai-siswa .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Halaman Nilai -->
    <div class="nilai-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Rekap Nilai Kuis & Evaluasi</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ Route::has('home') ? route('home') : url('/home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i>Kembali Ke Dasbor
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Nilai -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="nilai-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Rata-Rata Nilai</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">{{ $rataRataNilai }}</h4>
                    </div>
                    <div class="nilai-icon-box" style="background-color: #f0fdf4; color: #16a34a;">
                        <i class="fas fa-award"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    Dari {{ $jumlahBabBernilai }} bab yang sudah memiliki nilai evaluasi (KKM {{ $kkm }}).
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="nilai-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Bab Lulus Kuis</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">{{ $jumlahBabLulus }} / {{ $totalBabMateri }} Bab</h4>
                    </div>
                    <div class="nilai-icon-box" style="background-color: #eff6ff; color: #2563eb;">
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    Ketuntasan evaluasi kuis mencapai {{ $persenKetuntasan }}%.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="nilai-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Standar Kelulusan</div>
                        <h4 class="fw-bold text-dark mt-1 mb-0">Nilai {{ $kkm }}</h4>
                    </div>
                    <div class="nilai-icon-box" style="background-color: #fefce8; color: #ca8a04;">
                        <i class="fas fa-bullseye"></i>
                    </div>
                </div>
                <p class="text-muted small mb-0">
                    Nilai yang tersimpan selalu mengambil skor tertinggi yang pernah dicapai.
                </p>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Nilai per Bab -->
    <div class="nilai-card overflow-hidden mb-4">
        <div class="px-4 py-3 border-bottom bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <span class="fw-bold text-dark">
                <i class="me-2 text-secondary"></i>Rincian Nilai per Bab Materi
            </span>

            <!-- Kotak Pencarian di Kanan -->
            <div class="input-group nilai-search-box">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text"
                       id="cariNilaiBabInput"
                       class="form-control"
                       placeholder="Cari bab lalu tekan Enter..."
                       aria-label="Cari bab lalu tekan Enter"
                       autocomplete="off">
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelNilaiBabSiswa">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Bab</th>
                            <th>Judul Materi</th>
                            <th class="text-center">KKM</th>
                            <th class="text-center">Status Evaluasi</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarNilaiBab as $item)
                            @php
                                $bab = $item['bab'];
                                $nilai = $item['nilai'];
                                $tipe = $item['status_tipe'];
                                $sudahLulus = !empty($item['sudah_lulus']);
                            @endphp
                            <tr class="baris-nilai-bab-item"
                                data-cari-nilai="Bab {{ $bab->urutan_bab }} {{ $bab->judul_bab }} {{ $item['status_label'] }} {{ $nilai !== null ? $nilai : '' }}">
                                <td class="ps-4"><span class="badge bg-dark">Bab {{ $bab->urutan_bab }}</span></td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $bab->judul_bab }}</div>
                                </td>
                                <td class="text-center">{{ $kkm }}</td>
                                <td class="text-center">
                                    @if ($tipe === 'lulus')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-1 rounded-pill">
                                            {{ $item['status_label'] }}
                                        </span>
                                    @elseif ($tipe === 'remedial')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-1 rounded-pill">
                                            {{ $item['status_label'] }}
                                        </span>
                                    @elseif ($tipe === 'belum_lulus')
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1 rounded-pill">
                                            {{ $item['status_label'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-secondary border px-3 py-1 rounded-pill">
                                            {{ $item['status_label'] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $nilai !== null ? 'text-dark' : 'text-muted' }}">
                                    {{ $nilai !== null ? $nilai : '-' }}
                                </td>
                                <td class="text-end pe-4">
                                    @if (Route::has('kuis.bab.show'))
                                        <a href="{{ route('kuis.bab.show', $bab->id) }}{{ (!$sudahLulus && $tipe === 'remedial') ? '?mode=remedial' : '' }}"
                                           class="btn btn-sm {{ (!$sudahLulus && $tipe === 'remedial') ? 'btn-danger' : 'btn-outline-dark' }} rounded-3 px-3">
                                            {{ (!$sudahLulus && $tipe === 'remedial') ? 'Remedial' : ($sudahLulus ? 'Ulangi Kuis' : 'Kerjakan Kuis') }}
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data nilai bab materi.</td>
                            </tr>
                        @endforelse

                        <tr id="cariNilaiBabKosong" style="display: none;">
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada bab yang cocok dengan pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiNilaiBabWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiNilaiBab">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Rincian Nilai Bab">
                <ul class="pagination pagination-nilai-siswa mb-0 gap-1" id="daftarHalamanNilaiBab"></ul>
            </nav>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perHalaman = 10;
            const inputCari = document.getElementById('cariNilaiBabInput');
            const barisKosong = document.getElementById('cariNilaiBabKosong');
            const semuaBaris = Array.from(document.querySelectorAll('#tabelNilaiBabSiswa tbody tr.baris-nilai-bab-item'));
            const wrapperPaginasi = document.getElementById('paginasiNilaiBabWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiNilaiBab');
            const daftarHalaman = document.getElementById('daftarHalamanNilaiBab');
            let halamanAktif = 1;

            function barisTersedia() {
                return semuaBaris.filter(function (tr) {
                    return tr.getAttribute('data-filtered-out') !== '1';
                });
            }

            function renderPaginasiNilaiBab() {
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
                            renderPaginasiNilaiBab();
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
                            renderPaginasiNilaiBab();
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
                            renderPaginasiNilaiBab();
                        }
                    });
                    liNext.appendChild(btnNext);
                    daftarHalaman.appendChild(liNext);
                }
            }

            if (inputCari) {
                function saringNilaiBab() {
                    const kata = inputCari.value.toLowerCase().trim();
                    semuaBaris.forEach(function (tr) {
                        const teks = (tr.getAttribute('data-cari-nilai') || tr.textContent || '').toLowerCase();
                        const cocok = kata === '' || teks.includes(kata);
                        tr.setAttribute('data-filtered-out', cocok ? '0' : '1');
                    });
                    halamanAktif = 1;
                    renderPaginasiNilaiBab();
                }

                inputCari.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        saringNilaiBab();
                    }
                });
            }

            renderPaginasiNilaiBab();
        });
    </script>
@endsection