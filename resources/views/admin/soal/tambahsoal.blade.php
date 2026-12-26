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
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Tambah Soal Baru</h2>
        </div>
        <div>
            <a href="{{ route('admin.soal.index') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Bank Soal</span>
            </a>
        </div>
    </div>

    <!-- Form Tambah Soal -->
    <div class="modern-form-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex align-items-center">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                <span>Formulir Soal Pilihan Ganda</span>
            </span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.soal.store') }}" method="POST" id="formTambahSoal">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="materi_id" class="form-label fw-semibold text-dark">Pilih Bab Materi</label>
                        <select class="form-select rounded-3 @error('materi_id') is-invalid @enderror" id="materi_id" name="materi_id" required>
                            <option value="" disabled {{ old('materi_id') ? '' : 'selected' }}>-- Pilih Bab Materi Sejarah --</option>
                            @foreach ($materis as $materi)
                                <option value="{{ $materi->id }}" data-urutan="{{ $materi->urutan_bab }}" {{ old('materi_id') == $materi->id ? 'selected' : '' }}>
                                    Bab {{ $materi->urutan_bab }}: {{ $materi->judul_bab }}
                                </option>
                            @endforeach
                        </select>
                        @error('materi_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="subbab" class="form-label fw-semibold text-dark">Subbab</label>
                        <select class="form-select rounded-3 @error('subbab') is-invalid @enderror" id="subbab" name="subbab" required>
                            <option value="A" {{ old('subbab', 'A') == 'A' ? 'selected' : '' }}>Subbab A</option>
                            <option value="B" {{ old('subbab') == 'B' ? 'selected' : '' }}>Subbab B</option>
                            <option value="C" {{ old('subbab') == 'C' ? 'selected' : '' }}>Subbab C</option>
                            <option value="D" {{ old('subbab') == 'D' ? 'selected' : '' }}>Subbab D</option>
                        </select>
                        @error('subbab')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label for="tipe_soal" class="form-label fw-semibold text-dark">Tipe Soal</label>
                        <select class="form-select rounded-3 @error('tipe_soal') is-invalid @enderror" id="tipe_soal" name="tipe_soal" required>
                            <option value="utama" {{ old('tipe_soal', 'utama') == 'utama' ? 'selected' : '' }}>Soal Utama (Kuis)</option>
                            <option value="remedial" {{ old('tipe_soal') == 'remedial' ? 'selected' : '' }}>Soal Remedial</option>
                        </select>
                        @error('tipe_soal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="pertanyaan" class="form-label fw-semibold text-dark">Pertanyaan Soal</label>
                    <textarea class="form-control rounded-3 @error('pertanyaan') is-invalid @enderror" id="pertanyaan" name="pertanyaan" rows="3" placeholder="Tuliskan pertanyaan sejarah di sini..." required>{{ old('pertanyaan') }}</textarea>
                    @error('pertanyaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="opsi_a" class="form-label fw-semibold text-dark">Pilihan A</label>
                        <input type="text" class="form-control rounded-3 @error('opsi_a') is-invalid @enderror" id="opsi_a" name="opsi_a" value="{{ old('opsi_a') }}" placeholder="Teks jawaban A" required>
                        @error('opsi_a')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="opsi_b" class="form-label fw-semibold text-dark">Pilihan B</label>
                        <input type="text" class="form-control rounded-3 @error('opsi_b') is-invalid @enderror" id="opsi_b" name="opsi_b" value="{{ old('opsi_b') }}" placeholder="Teks jawaban B" required>
                        @error('opsi_b')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="opsi_c" class="form-label fw-semibold text-dark">Pilihan C</label>
                        <input type="text" class="form-control rounded-3 @error('opsi_c') is-invalid @enderror" id="opsi_c" name="opsi_c" value="{{ old('opsi_c') }}" placeholder="Teks jawaban C" required>
                        @error('opsi_c')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="opsi_d" class="form-label fw-semibold text-dark">Pilihan D</label>
                        <input type="text" class="form-control rounded-3 @error('opsi_d') is-invalid @enderror" id="opsi_d" name="opsi_d" value="{{ old('opsi_d') }}" placeholder="Teks jawaban D" required>
                        @error('opsi_d')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4 col-md-4">
                    <label for="kunci_jawaban" class="form-label fw-semibold text-dark">Kunci Jawaban Benar</label>
                    <select class="form-select rounded-3 @error('kunci_jawaban') is-invalid @enderror" id="kunci_jawaban" name="kunci_jawaban" required>
                        <option value="A" {{ old('kunci_jawaban') == 'A' ? 'selected' : '' }}>Pilihan A</option>
                        <option value="B" {{ old('kunci_jawaban') == 'B' ? 'selected' : '' }}>Pilihan B</option>
                        <option value="C" {{ old('kunci_jawaban') == 'C' ? 'selected' : '' }}>Pilihan C</option>
                        <option value="D" {{ old('kunci_jawaban') == 'D' ? 'selected' : '' }}>Pilihan D</option>
                    </select>
                    @error('kunci_jawaban')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.soal.index') }}" class="btn btn-light border px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Batal</span>
                    </a>
                    <button type="button" id="btnBukaKonfirmasiSimpanSoal" class="btn btn-dark px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Soal</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Simpan Soal -->
    <div class="modal fade" id="konfirmasiSimpanSoalModal" tabindex="-1" aria-labelledby="konfirmasiSimpanSoalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiSimpanSoalLabel">Konfirmasi Simpan Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin menyimpan soal ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinSimpanSoal" class="btn btn-dark rounded-3 px-4">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const babSelect = document.getElementById('materi_id');
            const subbabSelect = document.getElementById('subbab');
            if (babSelect && subbabSelect) {
                const allowedByBab = {
                    1: ['A', 'B', 'C'],
                    2: ['A', 'B', 'C'],
                    3: ['A', 'B'],
                    4: ['A', 'B', 'C', 'D'],
                };

                function getUrutanBab() {
                    const opt = babSelect.options[babSelect.selectedIndex];
                    if (!opt || !opt.value) return null;
                    if (opt.dataset.urutan) return parseInt(opt.dataset.urutan, 10);
                    const match = opt.textContent.match(/Bab\s*(\d+)/i);
                    return match ? parseInt(match[1], 10) : null;
                }

                function updateSubbab() {
                    const urutan = getUrutanBab();
                    const allowed = allowedByBab[urutan] || ['A', 'B', 'C', 'D'];

                    Array.from(subbabSelect.options).forEach(function (option) {
                        option.disabled = !allowed.includes(option.value);
                    });

                    if (!allowed.includes(subbabSelect.value)) {
                        subbabSelect.value = allowed[0];
                    }
                }

                updateSubbab();
                babSelect.addEventListener('change', updateSubbab);
            }

            const form = document.getElementById('formTambahSoal');
            const btnBuka = document.getElementById('btnBukaKonfirmasiSimpanSoal');
            const btnYakin = document.getElementById('btnYakinSimpanSoal');
            const modalEl = document.getElementById('konfirmasiSimpanSoalModal');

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