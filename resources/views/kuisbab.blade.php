@extends('layouts.panel')

@section('isi_halaman')
    @php
        $mode = $mode ?? 'normal';
        $remedialCounts = $remedialCounts ?? [];
        $ringkasanRemedial = [];
        foreach ($remedialCounts as $sub => $jml) {
            $ringkasanRemedial[] = "Subbab {$sub} ({$jml} soal)";
        }

        $xpKuisUtama = \App\Http\Controllers\KuisBabController::XP_KUIS_UTAMA ?? 50;
        $xpRemedial = \App\Http\Controllers\KuisBabController::XP_REMEDIAL ?? 25;
        $xpTargetMode = $mode === 'remedial' ? $xpRemedial : $xpKuisUtama;
    @endphp

    <style>
        .kuis-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .kuis-banner::after {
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
        .kuis-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .opsi-item {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .opsi-item:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }
        .opsi-item input[type="radio"]:checked + span {
            font-weight: 600;
            color: #0f172a;
        }
    </style>

    <div class="kuis-banner mt-4 mb-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                    Bab {{ $materi->urutan_bab }}
                </span>
                @if ($mode === 'remedial')
                    <span class="badge bg-warning text-dark px-3 py-1.5 rounded-3 fw-semibold">
                        Remedial
                    </span>
                @else
                    <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                        Kuis Utama
                    </span>
                @endif
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-1.5 rounded-3">
                    +{{ $xpTargetMode }} XP
                </span>
            </div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">
                {{ $mode === 'remedial' ? 'Kuis + Remedial: ' : 'Kuis Evaluasi: ' }}{{ $materi->judul_bab }}
            </h2>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ url('/modul/' . $materi->id) }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Kembali ke Materi</span>
            </a>
        </div>
    </div>

    @if ($soals->isEmpty())
        <div class="kuis-card p-5 text-center mb-4">
            <h6 class="fw-bold text-dark mb-1">Belum ada soal untuk bab ini</h6>
            <p class="text-muted small mb-3">Soal utama untuk bab ini belum tersedia di bank soal.</p>
            <a href="{{ url('/modul/' . $materi->id) }}" class="btn btn-dark rounded-3 px-4">Kembali ke Materi</a>
        </div>
    @else
        <form action="{{ route('modul.kuis.submit', $materi->id) }}" method="POST">
            <input type="hidden" name="remedial_counts" value="{{ json_encode($remedialCounts) }}">
            @csrf
            <input type="hidden" name="mode" value="{{ $mode }}">

            @foreach ($soals as $index => $soal)
                @php
                    $opsi = [
                        'A' => $soal->opsi_a,
                        'B' => $soal->opsi_b,
                        'C' => $soal->opsi_c,
                        'D' => $soal->opsi_d,
                    ];
                @endphp

                <div class="kuis-card p-4 mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <span class="badge bg-dark rounded-3 px-2.5 py-1">Soal {{ $index + 1 }} dari {{ $soals->count() }}</span>
                        <div class="d-flex gap-1">
                            <span class="badge bg-light text-dark border rounded-3 px-2.5 py-1">Subbab {{ $soal->subbab }}</span>
                            <span class="badge {{ $soal->tipe_soal === 'remedial' ? 'bg-warning-subtle text-dark border border-warning' : 'bg-light text-secondary border' }} rounded-3 px-2.5 py-1 text-capitalize">
                                {{ $soal->tipe_soal }}
                            </span>
                        </div>
                    </div>

                    <div class="fw-semibold text-dark mb-3" style="font-size: 0.98rem; line-height: 1.65;">
                        {{ $soal->pertanyaan }}
                    </div>

                    <div class="d-flex flex-column gap-2">
                        @foreach ($opsi as $huruf => $teksOpsi)
                            <label class="opsi-item">
                                <input class="form-check-input mt-1"
                                       type="radio"
                                       name="jawaban[{{ $soal->id }}]"
                                       value="{{ $huruf }}"
                                       required>
                                <span style="font-size: 0.92rem; line-height: 1.55;">
                                    <strong>{{ $huruf }}.</strong> {{ $teksOpsi }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-end align-items-center mt-4 mb-5">
                <button type="submit" class="btn btn-dark fw-semibold rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2">
                    <span>Kirim Jawaban</span>
                </button>
            </div>
        </form>
    @endif
@endsection