@extends('layouts.panel')

@section('isi_halaman')
    @php
        $user = Auth::user();
        $hasFoto = !empty($user->foto);
        $statusProfil = session('status');
    @endphp

    <style>
        .profil-header-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .profil-header-banner::after {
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
        .modern-profil-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
        .profil-avatar-lg {
            width: 88px;
            height: 88px;
            border-radius: 22px;
            background-color: #212529;
            color: #ffffff;
            font-size: 2.2rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 8px 20px -4px rgba(33, 37, 41, 0.25);
        }
        .profil-avatar-lg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .form-control:focus {
            border-color: #212529;
            box-shadow: 0 0 0 0.2rem rgba(33, 37, 41, 0.12);
        }
    </style>

    <!-- Header Banner Profil -->
    <div class="profil-header-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Profil Saya</h2>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dasbor
            </a>
        </div>
    </div>

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" id="formEditProfil">
        @csrf
        @method('PUT')

        <div class="row g-4 mb-4">
            <!-- Kartu Ringkasan Akun -->
            <div class="col-xl-4">
                <div class="modern-profil-card h-100">
                    <div class="bg-white py-3 px-4 border-bottom d-flex align-items-center">
                        <span class="fw-bold text-dark">Ringkasan Akun</span>
                    </div>
                    <div class="card-body text-center p-4 d-flex flex-column justify-content-center">
                        <div class="mb-2">
                            <div class="profil-avatar-lg">
                                @if ($hasFoto)
                                    <img id="previewFotoProfil" src="{{ asset('storage/' . $user->foto) }}" alt="Foto {{ $user->name }}">
                                @else
                                    <img id="previewFotoProfil" src="" alt="Preview Foto" class="d-none">
                                    <span id="inisialFotoProfil">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="inputFotoProfil" class="btn btn-sm btn-outline-dark rounded-3 px-3 fw-semibold" style="cursor: pointer;">
                                <i class="fas {{ $hasFoto ? 'fa-camera-rotate' : 'fa-plus' }} me-1"></i>
                                <span id="labelTombolFoto">{{ $hasFoto ? 'Edit Foto' : 'Tambah Foto' }}</span>
                            </label>
                            <input type="file"
                                   id="inputFotoProfil"
                                   name="foto"
                                   accept="image/jpg,image/jpeg,image/png,image/webp"
                                   class="d-none @error('foto') is-invalid @enderror">
                            <div class="form-text mt-1" style="font-size: 0.75rem;">JPG, PNG, WEBP • Maks. 2 MB</div>
                            @error('foto')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-center gap-2 mb-4">
                            @if ($user->role === 'admin')
                                <span class="badge bg-dark px-3 py-2 rounded-pill">
                                     Guru / Pengelola
                                </span>
                            @else
                                <span class="badge bg-dark px-3 py-2 rounded-pill">
                                     Siswa
                                </span>
                            @endif
                        </div>

                        <div class="border-top pt-3 text-start small text-muted">
                            <div class="d-flex justify-content-between py-1">
                                <span>Status Akun</span>
                                <span class="text-success fw-semibold"><i class="fas fa-circle small me-1"></i>Aktif</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span>Bergabung Sejak</span>
                                <span class="text-dark fw-semibold">{{ $user->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Form Edit Profil & Ganti Kata Sandi -->
            <div class="col-xl-8">
                <div class="modern-profil-card h-100">
                    <div class="bg-white py-3 px-4 border-bottom d-flex align-items-center">
                        <span class="fw-bold text-dark">Perbarui Data Diri</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold text-dark">Nama Lengkap</label>
                                <input type="text" class="form-control rounded-3 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold text-dark">Alamat Email</label>
                                <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="p-3 rounded-3 mb-4" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="fw-semibold text-dark small mb-1">
                                <i class="fas fa-lock me-1 text-secondary"></i> Keamanan &amp; Kata Sandi
                            </div>
                            <p class="text-muted small mb-3">
                                Kosongkan kolom di bawah ini jika tidak ingin mengganti kata sandi saat ini.
                            </p>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold text-dark small">Kata Sandi Baru</label>
                                    <input type="password" class="form-control rounded-3 bg-white @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold text-dark small">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" class="form-control rounded-3 bg-white" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('home') }}" class="btn btn-light border px-4 rounded-3">
                                Batal
                            </a>
                            <button type="button" id="btnBukaKonfirmasiProfil" class="btn btn-dark px-4 rounded-3">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Modal Konfirmasi Ubah Profil -->
    <div class="modal fade" id="konfirmasiUbahProfilModal" tabindex="-1" aria-labelledby="konfirmasiUbahProfilLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiUbahProfilLabel">Konfirmasi Perubahan Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin merubah profil anda?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinUbahProfil" class="btn btn-dark rounded-3 px-4">Ya, Ubah</button>
                </div>
            </div>
        </div>
    </div>

    @if ($statusProfil)
        <!-- Modal Hasil Ubah Profil -->
        <div class="modal fade" id="hasilUbahProfilModal" tabindex="-1" aria-labelledby="hasilUbahProfilLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold w-100 text-center" id="hasilUbahProfilLabel">Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body py-4 text-center">
                        Profil anda berhasil diperbarui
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
            const inputFoto = document.getElementById('inputFotoProfil');
            const previewImg = document.getElementById('previewFotoProfil');
            const inisialSpan = document.getElementById('inisialFotoProfil');
            const labelBtn = document.getElementById('labelTombolFoto');

            if (inputFoto && previewImg) {
                inputFoto.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) {
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('d-none');
                        if (inisialSpan) {
                            inisialSpan.classList.add('d-none');
                        }
                        if (labelBtn) {
                            labelBtn.textContent = 'Edit Foto';
                        }
                    };
                    reader.readAsDataURL(file);
                });
            }

            const form = document.getElementById('formEditProfil');
            const btnBuka = document.getElementById('btnBukaKonfirmasiProfil');
            const btnYakin = document.getElementById('btnYakinUbahProfil');
            const modalEl = document.getElementById('konfirmasiUbahProfilModal');

            if (form && btnBuka && btnYakin && modalEl && typeof bootstrap !== 'undefined') {
                const modalKonfirmasi = new bootstrap.Modal(modalEl);

                btnBuka.addEventListener('click', function () {
                    if (!form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }
                    modalKonfirmasi.show();
                });

                btnYakin.addEventListener('click', function () {
                    btnYakin.disabled = true;
                    form.submit();
                });
            }

            const modalHasilEl = document.getElementById('hasilUbahProfilModal');
            if (modalHasilEl && typeof bootstrap !== 'undefined') {
                const modalHasil = new bootstrap.Modal(modalHasilEl);
                modalHasil.show();
            }
        });
    </script>
@endsection