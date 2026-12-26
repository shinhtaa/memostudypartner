@extends('layouts.panel')

@section('isi_halaman')
    @php
        $statusPesan = session('status');
        $pesanHasil = 'Soal telah dihapus';
        if ($statusPesan) {
            if (str_contains(strtolower($statusPesan), 'ditambahkan')) {
                $pesanHasil = 'Soal baru berhasil ditambahkan!';
            } elseif (str_contains(strtolower($statusPesan), 'diperbarui') || str_contains(strtolower($statusPesan), 'diubah')) {
                $pesanHasil = 'Soal berhasil diubah!';
            } elseif (str_contains(strtolower($statusPesan), 'dihapus')) {
                $pesanHasil = 'Soal telah dihapus';
            } else {
                $pesanHasil = $statusPesan;
            }
        }
        $totalSoal = method_exists($soals, 'total') ? $soals->total() : $soals->count();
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
        .pagination-soal .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-soal .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-soal .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Banner -->
    <div class="admin-page-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Kelola Bank Soal</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali Ke Dasbor</span>
            </a>
            <a href="{{ route('admin.soal.create') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Soal Baru</span>
            </a>
        </div>
    </div>

    <!-- Tabel Bank Soal -->
    <div class="modern-table-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                <span>Daftar Soal Evaluasi Per Bab</span>
            </span>
            <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">Total: {{ $totalSoal }} Soal</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBankSoal">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-center" style="width: 65px;">No</th>
                            <th style="width: 245px;">Bab &amp; Subbab</th>
                            <th>Pertanyaan Soal</th>
                            <th style="width: 100px;" class="text-center">Kunci</th>
                            <th style="width: 195px;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($soals as $index => $soal)
                            <tr class="baris-soal-item">
                                <td class="ps-4 text-center fw-semibold text-muted nomor-urut-soal">{{ $index + 1 }}</td>
                                <td class="py-3">
                                    <div class="d-flex flex-wrap gap-1 mb-1">
                                        <span class="badge bg-dark">Bab {{ $soal->materi->urutan_bab }}</span>
                                        <span class="badge bg-secondary">Subbab {{ $soal->subbab }}</span>
                                        @if ($soal->tipe_soal === 'remedial')
                                            <span class="badge bg-warning text-dark">Remedial</span>
                                        @else
                                            <span class="badge bg-light text-dark border">Utama</span>
                                        @endif
                                    </div>
                                    <div class="small fw-semibold text-dark">{{ \Illuminate\Support\Str::limit($soal->materi->judul_bab, 45) }}</div>
                                </td>
                                <td class="py-3 text-dark">{{ \Illuminate\Support\Str::limit($soal->pertanyaan, 110) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-3 fw-bold fs-6">
                                        {{ $soal->kunci_jawaban }}
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('admin.soal.edit', $soal->id) }}" class="btn btn-sm btn-light border rounded-3 text-nowrap d-inline-flex align-items-center gap-1 text-warning fw-semibold">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('admin.soal.destroy', $soal->id) }}" method="POST" class="d-inline m-0 form-hapus-soal">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-light border rounded-3 text-nowrap d-inline-flex align-items-center gap-1 text-danger fw-semibold btn-buka-hapus-soal">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <div class="d-flex justify-content-center mb-2 text-secondary opacity-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                                            <line x1="9" y1="12" x2="15" y2="12"></line>
                                            <line x1="9" y1="16" x2="13" y2="16"></line>
                                        </svg>
                                    </div>
                                    <p class="mb-0">Belum ada soal di bank soal. Klik tombol <strong>+ Tambah Soal Baru</strong> di atas untuk mulai membuat soal.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiSoalWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiSoal">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Bank Soal">
                <ul class="pagination pagination-soal mb-0 gap-1" id="daftarHalamanSoal"></ul>
            </nav>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Soal -->
    <div class="modal fade" id="konfirmasiHapusSoalModal" tabindex="-1" aria-labelledby="konfirmasiHapusSoalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiHapusSoalLabel">Konfirmasi Hapus Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin menghapus soal ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinHapusSoal" class="btn btn-danger rounded-3 px-4">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    @if ($statusPesan)
        <!-- Modal Hasil Aksi Soal -->
        <div class="modal fade" id="hasilAksiSoalModal" tabindex="-1" aria-labelledby="hasilAksiSoalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold w-100 text-center" id="hasilAksiSoalLabel">Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body py-4 text-center">
                        {{ $pesanHasil }}
                    </div>
                    <div class="modal-footer border-top justify-content-center">
                        <button type="button" class="btn btn-dark rounded-3 px-4" data-bs-dismiss="modal">Oke</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const perHalaman = 10;
            const semuaBaris = Array.from(document.querySelectorAll('#tabelBankSoal tbody tr.baris-soal-item'));
            const wrapperPaginasi = document.getElementById('paginasiSoalWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiSoal');
            const daftarHalaman = document.getElementById('daftarHalamanSoal');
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
                    const selNo = tr.querySelector('.nomor-urut-soal');
                    if (selNo) {
                        selNo.textContent = String(i + 1);
                    }
                }

                if (wrapperPaginasi && infoPaginasi && daftarHalaman) {
                    wrapperPaginasi.style.setProperty('display', 'flex', 'important');
                    infoPaginasi.textContent = 'Menampilkan ' + (mulaiIdx + 1) + '–' + akhirIdx + ' dari ' + totalData + ' soal';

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

            // Sinkronkan jika pencarian navbar menyaring baris tabel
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

            const modalHapusEl = document.getElementById('konfirmasiHapusSoalModal');
            const btnYakinHapus = document.getElementById('btnYakinHapusSoal');
            let formAktif = null;

            if (modalHapusEl && btnYakinHapus && typeof bootstrap !== 'undefined') {
                const modalHapus = new bootstrap.Modal(modalHapusEl);

                document.querySelectorAll('.btn-buka-hapus-soal').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        formAktif = btn.closest('form.form-hapus-soal');
                        if (formAktif) {
                            modalHapus.show();
                        }
                    });
                });

                btnYakinHapus.addEventListener('click', function () {
                    if (formAktif) {
                        btnYakinHapus.disabled = true;
                        formAktif.submit();
                    }
                });
            }

            const modalHasilEl = document.getElementById('hasilAksiSoalModal');
            if (modalHasilEl && typeof bootstrap !== 'undefined') {
                const modalHasil = new bootstrap.Modal(modalHasilEl);
                modalHasil.show();
            }
        });
    </script>
@endsection