@extends('layouts.panel')

@section('isi_halaman')
    @php
        $babSebelumnya = $babSebelumnya ?? null;
        $babBerikutnya = $babBerikutnya ?? null;
        $isiTeks = (string) ($materi->isi_materi ?? '');
        $perkiraanMenit = max(1, (int) ceil(str_word_count(strip_tags($isiTeks)) / 180));
    @endphp

    <style>
        .reading-progress-track {
            position: fixed;
            top: 62px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: rgba(33, 37, 41, 0.08);
            z-index: 1020;
        }
        .reading-progress-fill {
            height: 100%;
            width: 0%;
            background-color: #212529;
            transition: width 0.12s ease-out;
        }
        .online-module-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .online-module-banner::after {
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
        .module-pill {
            background-color: rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 0.76rem;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .module-reader-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background-color: #ffffff;
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }
        .module-reader-topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #eef2f6;
            padding: 14px 28px;
        }
        .module-reader-body {
            padding: 36px 28px;
        }
        @media (min-width: 768px) {
            .module-reader-body {
                padding: 40px 44px;
            }
        }
        .module-summary-callout {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #212529;
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: -25px;
            margin-bottom: 30px;
            text-align: justify;
        }
        .module-content-text {
            width: 100%;
            max-width: 100%;
            font-size: 1rem;
            line-height: 1.9;
            color: #1e293b;
            text-align: justify;
            text-justify: inter-word;
            white-space: pre-line;
            word-wrap: break-word;
        }
        .module-content-text.font-nyaman {
            font-size: 1.08rem;
            line-height: 2.0;
        }
        .module-nav-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 28px;
        }
    </style>

    <!-- Indikator Progres Membaca di Bagian Atas -->
    <div class="reading-progress-track" aria-hidden="true">
        <div class="reading-progress-fill" id="readingProgressFill"></div>
    </div>

    <!-- Spanduk Kepala Modul -->
    <div class="online-module-banner mt-4 mb-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="module-pill">
                    <span>Bab {{ $materi->urutan_bab }}</span>
                </span>
                <span class="module-pill">
                    <span>~{{ $perkiraanMenit }} menit baca</span>
                </span>
                <span class="module-pill">
                    <span>+20 XP</span>
                </span>
            </div>
            <h2 class="fw-bold mb-0" style="letter-spacing: -0.5px;">{{ $materi->judul_bab }}</h2>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('modul') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                <span>Daftar Modul</span>
            </a>
        </div>
    </div>

    <!-- Kartu Pembaca Modul Online -->
    <div class="module-reader-card mb-4">
        <div class="module-reader-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 text-dark fw-semibold">
                <span>Materi Pembelajaran</span>
            </div>

            <button type="button" id="btnUkuranHuruf" class="btn btn-sm btn-light border rounded-3 d-inline-flex align-items-center gap-1 fw-medium">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="4 7 4 4 20 4 20 7"></polyline>
                    <line x1="9" y1="20" x2="15" y2="20"></line>
                    <line x1="12" y1="4" x2="12" y2="20"></line>
                </svg>
                <span id="labelUkuranHuruf">Perbesar Huruf</span>
            </button>
        </div>

        <div class="module-reader-body">
            @if (!empty($materi->ringkasan))
                <div class="module-summary-callout">
                    <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 0.7px;">
                        Fokus Pembelajaran Bab Ini
                    </div>
                    <div class="text-dark fw-medium" style="font-size: 0.94rem; line-height: 1.65;">
                        {{ $materi->ringkasan }}
                    </div>
                </div>
            @endif

            <div class="module-content-text" id="isiBacaanModul">{{ $materi->isi_materi }}</div>
        </div>

        <div class="module-nav-footer d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
            <div>
                @if (!empty($babSebelumnya))
                    <a href="{{ route('modul.detail', $babSebelumnya->id) }}" class="btn btn-light border px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <span>Bab {{ $babSebelumnya->urutan_bab }}</span>
                    </a>
                @endif
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('modul.kuis', $materi->id) }}" class="btn btn-dark px-4 py-2 rounded-3 d-inline-flex align-items-center gap-2 fw-semibold">
                    <span>Lanjut ke Kuis</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fill = document.getElementById('readingProgressFill');
            const btnUkuran = document.getElementById('btnUkuranHuruf');
            const labelUkuran = document.getElementById('labelUkuranHuruf');
            const isiBacaan = document.getElementById('isiBacaanModul');

            function updateProgress() {
                if (!fill) return;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                if (docHeight <= 0) {
                    fill.style.width = '100%';
                    return;
                }
                const progress = Math.min(100, Math.max(0, (window.scrollY / docHeight) * 100));
                fill.style.width = progress + '%';
            }

            window.addEventListener('scroll', updateProgress, { passive: true });
            updateProgress();

            if (btnUkuran && isiBacaan && labelUkuran) {
                btnUkuran.addEventListener('click', function () {
                    const diperbesar = isiBacaan.classList.toggle('font-nyaman');
                    labelUkuran.textContent = diperbesar ? 'Ukuran Normal' : 'Perbesar Huruf';
                });
            }
        });
    </script>
@endsection