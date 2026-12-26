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
    </style>

    <!-- Header Banner -->
    <div class="admin-page-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Edit Soal Evaluasi</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.soal.index') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Bank Soal</span>
            </a>
        </div>
    </div>

    <div class="modern-form-card mb-4">
        <div class="bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark d-inline-flex align-items-center gap-2">
                <span>Formulir Perubahan Butir Soal</span>
            </span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.soal.update', $soal->id) }}" method="POST" id="formEditSoal">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilih Bab Materi</label>
                        <select class="form-select rounded-3" id="materi_id" name="materi_id" required>
                            @foreach ($materis as $materi)
                                <option value="{{ $materi->id }}" data-urutan="{{ $materi->urutan_bab }}" @if(old('materi_id', $soal->materi_id) == $materi->id) selected @endif>
                                    Bab {{ $materi->urutan_bab }}: {{ $materi->judul_bab }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Subbab</label>
                        <select class="form-select rounded-3" id="subbab" name="subbab" required>
                            <option value="A" @if(old('subbab', $soal->subbab) == 'A') selected @endif>Subbab A</option>
                            <option value="B" @if(old('subbab', $soal->subbab) == 'B') selected @endif>Subbab B</option>
                            <option value="C" @if(old('subbab', $soal->subbab) == 'C') selected @endif>Subbab C</option>
                            <option value="D" @if(old('subbab', $soal->subbab) == 'D') selected @endif>Subbab D</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tipe Soal</label>
                        <select class="form-select rounded-3" name="tipe_soal" required>
                            <option value="utama" @if(old('tipe_soal', $soal->tipe_soal) == 'utama') selected @endif>Soal Utama (Kuis)</option>
                            <option value="remedial" @if(old('tipe_soal', $soal->tipe_soal) == 'remedial') selected @endif>Soal Remedial</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pertanyaan Soal</label>
                    <textarea class="form-control rounded-3" name="pertanyaan" rows="3" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilihan A</label>
                        <input type="text" class="form-control rounded-3" name="opsi_a" value="{{ old('opsi_a', $soal->opsi_a) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilihan B</label>
                        <input type="text" class="form-control rounded-3" name="opsi_b" value="{{ old('opsi_b', $soal->opsi_b) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilihan C</label>
                        <input type="text" class="form-control rounded-3" name="opsi_c" value="{{ old('opsi_c', $soal->opsi_c) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Pilihan D</label>
                        <input type="text" class="form-control rounded-3" name="opsi_d" value="{{ old('opsi_d', $soal->opsi_d) }}" required>
                    </div>
                </div>

                <div class="mb-4 col-md-4">
                    <label class="form-label fw-semibold">Kunci Jawaban Benar</label>
                    <select class="form-select rounded-3" name="kunci_jawaban" required>
                        <option value="A" @if(old('kunci_jawaban', $soal->kunci_jawaban) == 'A') selected @endif>Pilihan A</option>
                        <option value="B" @if(old('kunci_jawaban', $soal->kunci_jawaban) == 'B') selected @endif>Pilihan B</option>
                        <option value="C" @if(old('kunci_jawaban', $soal->kunci_jawaban) == 'C') selected @endif>Pilihan C</option>
                        <option value="D" @if(old('kunci_jawaban', $soal->kunci_jawaban) == 'D') selected @endif>Pilihan D</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('admin.soal.index') }}" class="btn btn-light border px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                        <span>Batal</span>
                    </a>
                    <button type="button" id="btnBukaKonfirmasiEditSoal" class="btn btn-dark px-4 rounded-3 d-inline-flex align-items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Konfirmasi Ubah Soal -->
    <div class="modal fade" id="konfirmasiEditSoalModal" tabindex="-1" aria-labelledby="konfirmasiEditSoalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold w-100 text-center" id="konfirmasiEditSoalLabel">Konfirmasi Perubahan Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    Apakah anda yakin ingin merubah soal ini?
                </div>
                <div class="modal-footer border-top justify-content-center gap-2">
                    <button type="button" class="btn btn-light border rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" id="btnYakinEditSoal" class="btn btn-dark rounded-3 px-4">Ya, Ubah</button>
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

            const form = document.getElementById('formEditSoal');
            const btnBuka = document.getElementById('btnBukaKonfirmasiEditSoal');
            const btnYakin = document.getElementById('btnYakinEditSoal');
            const modalEl = document.getElementById('konfirmasiEditSoalModal');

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