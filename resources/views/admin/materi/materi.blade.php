@extends('layouts.panel')

@section('isi_halaman')
    @php
        $statusPesan = session('status');
        $pesanHasil = 'Bab telah dihapus';
        if ($statusPesan) {
            if (str_contains(strtolower($statusPesan), 'ditambahkan')) {
                $pesanHasil = 'Bab baru berhasil ditambahkan!';
            } elseif (str_contains(strtolower($statusPesan), 'diperbarui') || str_contains(strtolower($statusPesan), 'diubah')) {
                $pesanHasil = 'Bab berhasil diubah!';
            } elseif (str_contains(strtolower($statusPesan), 'dihapus')) {
                $pesanHasil = 'Bab telah dihapus';
            } else {
                $pesanHasil = $statusPesan;
            }
        }
        $totalBab = method_exists($materis, 'total') ? $materis->total() : $materis->count();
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
        .pagination-materi .page-link {
            color: #212529;
            border-color: #e2e8f0;
            font-size: 0.84rem;
            padding: 0.38rem 0.72rem;
            border-radius: 8px;
        }
        .pagination-materi .page-item.active .page-link {
            background-color: #212529;
            border-color: #212529;
            color: #ffffff;
            font-weight: 600;
        }
        .pagination-materi .page-item.disabled .page-link {
            color: #94a3b8;
            background-color: #f8fafc;
        }
    </style>

    <!-- Header Banner -->
    <div class="admin-page-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Kelola Bab Materi</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3 d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali Ke Dasbor</span>
            </a>
            <a href="{{ route('admin.materi.create') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Bab Baru</span>
            </a>
        </div>
    </div>

    <!-- Tabel Bab Materi -->
    <div class="modern-table-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark">Daftar Bab Materi Sejarah</span>
            <span class="badge bg-light text-dark border px-3 py-1 rounded-pill">Total: {{ $totalBab }} Bab</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBabMateri">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-center" style="width: 100px;">Urutan</th>
                            <th>Judul Bab &amp; Ringkasan</th>
                            <th style="width: 195px;" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materis as $materi)
                            <tr class="baris-materi-item">
                                <td class="ps-4 text-center">
                                    <span class="badge bg-dark px-3 py-2 rounded-3">Bab {{ $materi->urutan_bab }}</span>
                                </td>
                                <td class="py-3">
                                    <div class="fw-bold text-dark mb-1">{{ $materi->judul_bab }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($materi->ringkasan, 110) }}</div>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                        <a href="{{ route('admin.materi.edit', $materi->id) }}" class="btn btn-sm btn-light border rounded-3 text-nowrap d-inline-flex align-items-center gap-1 text-warning fw-semibold">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                        <form action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST" class="d-inline m-0 form-hapus-bab">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-light border rounded-3 text-nowrap d-inline-flex align-items-center gap-1 text-danger fw-semibold btn-buka-hapus-bab">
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
                                <td colspan="3" class="text-center text-muted py-5">
                                    <div class="d-flex justify-content-center mb-2 text-secondary opacity-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </div>
                                    <p class="mb-0">Belum ada bab materi. Klik tombol <strong>+ Tambah Bab Baru</strong> di atas untuk mulai mengisi modul.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Paginasi Per 10 Data -->
        <div class="bg-white py-3 px-4 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="paginasiMateriWrapper" style="display: none !important;">
            <div class="small text-muted" id="infoPaginasiMateri">Menampilkan 0 data</div>
            <nav aria-label="Paginasi Bab Materi">
                <ul class="pagination pagination-materi mb-0 gap-1" id="daftarHalamanMateri"></ul>
            </nav>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Bab -->
    <div class="modal fade" id="konfirmasiHapusBabModal" tabindex="-1" aria-labelledby="konfirmasiHapusBabLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiHapusBabLabel">Konfirmasi Hapus Bab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin menghapus bab ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinHapusBab" class="btn btn-danger rounded-3 px-4">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>

    @if ($statusPesan)
        <!-- Modal Hasil Aksi Bab -->
        <div class="modal fade" id="hasilAksiBabModal" tabindex="-1" aria-labelledby="hasilAksiBabLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold w-100 text-center" id="hasilAksiBabLabel">Informasi</h5>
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
            const semuaBaris = Array.from(document.querySelectorAll('#tabelBabMateri tbody tr.baris-materi-item'));
            const wrapperPaginasi = document.getElementById('paginasiMateriWrapper');
            const infoPaginasi = document.getElementById('infoPaginasiMateri');
            const daftarHalaman = document.getElementById('daftarHalamanMateri');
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

            const modalHapusEl = document.getElementById('konfirmasiHapusBabModal');
            const btnYakinHapus = document.getElementById('btnYakinHapusBab');
            let formAktif = null;

            if (modalHapusEl && btnYakinHapus && typeof bootstrap !== 'undefined') {
                const modalHapus = new bootstrap.Modal(modalHapusEl);

                document.querySelectorAll('.btn-buka-hapus-bab').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        formAktif = btn.closest('form.form-hapus-bab');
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

            const modalHasilEl = document.getElementById('hasilAksiBabModal');
            if (modalHasilEl && typeof bootstrap !== 'undefined') {
                const modalHasil = new bootstrap.Modal(modalHasilEl);
                modalHasil.show();
            }
        });
    </script>
@endsection