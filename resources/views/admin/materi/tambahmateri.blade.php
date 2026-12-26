@extends('layouts.panel')

@section('isi_halaman')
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
        .modern-form-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #212529;
            box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.12);
        }
    </style>

    <!-- Header Banner -->
    <div class="admin-page-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Tambah Bab Materi</h2>
        </div>
        <div>
            <a href="{{ route('admin.materi.index') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Daftar Bab</span>
            </a>
        </div>
    </div>

    <!-- Form Tambah Materi -->
    <div class="modern-form-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex align-items-center">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                <span>Formulir Bab Materi Sejarah</span>
            </span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.materi.store') }}" method="POST" id="formTambahMateri">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="urutan_bab" class="form-label fw-semibold text-dark">Urutan Bab</label>
                        <input type="number" class="form-control rounded-3 @error('urutan_bab') is-invalid @enderror" id="urutan_bab" name="urutan_bab" value="{{ old('urutan_bab', 1) }}" min="1" required>
                        @error('urutan_bab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-9">
                        <label for="judul_bab" class="form-label fw-semibold text-dark">Judul Bab</label>
                        <input type="text" class="form-control rounded-3 @error('judul_bab') is-invalid @enderror" id="judul_bab" name="judul_bab" value="{{ old('judul_bab') }}" placeholder="Contoh: Kolonialisme dan Imperialisme Barat di Indonesia" required>
                        @error('judul_bab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="ringkasan" class="form-label fw-semibold text-dark">Ringkasan Singkat</label>
                    <textarea class="form-control rounded-3 @error('ringkasan') is-invalid @enderror" id="ringkasan" name="ringkasan" rows="2" placeholder="Deskripsi singkat tentang apa yang dipelajari pada bab ini..." required>{{ old('ringkasan') }}</textarea>
                    @error('ringkasan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="isi_materi" class="form-label fw-semibold text-dark">Isi Materi Lengkap</label>
                    <textarea class="form-control rounded-3 @error('isi_materi') is-invalid @enderror" id="isi_materi" name="isi_materi" rows="10" placeholder="Tuliskan uraian lengkap materi sejarah kelas 11 untuk bab ini..." required>{{ old('isi_materi') }}</textarea>
                    @error('isi_materi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.materi.index') }}" class="btn btn-light border px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Batal</span>
                    </a>
                    <button type="button" id="btnBukaKonfirmasiMateri" class="btn btn-dark px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Bab</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Simpan Bab -->
    <div class="modal fade" id="konfirmasiSimpanBabModal" tabindex="-1" aria-labelledby="konfirmasiSimpanBabLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiSimpanBabLabel">Konfirmasi Simpan Bab</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin menyimpan bab ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinSimpanBab" class="btn btn-dark rounded-3 px-4">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formTambahMateri');
            const btnBuka = document.getElementById('btnBukaKonfirmasiMateri');
            const btnYakin = document.getElementById('btnYakinSimpanBab');
            const modalEl = document.getElementById('konfirmasiSimpanBabModal');

            if (!form || !btnBuka || !btnYakin || !modalEl || typeof bootstrap === 'undefined') return;

            const modalInstance = new bootstrap.Modal(modalEl);

            btnBuka.addEventListener('click', function () {
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }
                modalInstance.show();
            });

            btnYakin.addEventListener('click', function () {
                btnYakin.disabled = true;
                form.submit();
            });
        });
    </script>
@endsection