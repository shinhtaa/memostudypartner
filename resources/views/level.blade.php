@extends('layouts.panel')

@section('isi_halaman')
    @php
        $userLogin = \Illuminate\Support\Facades\Auth::user();
        $xpDbAman = ($userLogin && \Illuminate\Support\Facades\Schema::hasColumn('users', 'xp'))
            ? min(500, max(0, (int) ($userLogin->xp ?? 0)))
            : 0;

        $xpTampil = isset($totalXp) ? min(500, max(0, (int) $totalXp)) : $xpDbAman;
        if ($xpDbAman > 0 && $xpTampil === 0) {
            $xpTampil = $xpDbAman;
        }

        $maxXpTampil = isset($maxXp) ? (int) $maxXp : 500;
        $maxLevelTampil = isset($maxLevel) ? (int) $maxLevel : 5;

        if ($xpTampil >= 400) {
            $levelTampil = 5;
        } elseif ($xpTampil >= 300) {
            $levelTampil = 4;
        } elseif ($xpTampil >= 200) {
            $levelTampil = 3;
        } elseif ($xpTampil >= 100) {
            $levelTampil = 2;
        } else {
            $levelTampil = 1;
        }

        $daftarLevelDefault = [
            1 => [
                'level' => 1,
                'nama' => 'Pemula Sejarah',
                'min_xp' => 0,
                'max_xp' => 99,
                'deskripsi' => 'Tahap awal mengenal modul Sejarah Kelas 11 dan mulai mengumpulkan XP.',
            ],
            2 => [
                'level' => 2,
                'nama' => 'Penjelajah Arsip',
                'min_xp' => 100,
                'max_xp' => 199,
                'deskripsi' => 'Sudah mulai menuntaskan bacaan modul dan kuis bab awal.',
            ],
            3 => [
                'level' => 3,
                'nama' => 'Penelaah Peristiwa',
                'min_xp' => 200,
                'max_xp' => 299,
                'deskripsi' => 'Melewati pertengahan materi dan aktif menguji pemahaman bab.',
            ],
            4 => [
                'level' => 4,
                'nama' => 'Analis Sejarah',
                'min_xp' => 300,
                'max_xp' => 399,
                'deskripsi' => 'Mendekati ketuntasan seluruh bab dan memperdalam analisis sejarah.',
            ],
            5 => [
                'level' => 5,
                'nama' => 'Mentor Memo',
                'min_xp' => 400,
                'max_xp' => 500,
                'deskripsi' => 'Tingkat tertinggi (Max Level 5) untuk siswa yang konsisten menuntaskan materi.',
            ],
        ];

        $daftarLevelTampil = !empty($daftarLevel) ? $daftarLevel : $daftarLevelDefault;
        $infoLevelAktifTampil = $infoLevelAktif ?? ($daftarLevelDefault[$levelTampil] ?? $daftarLevelDefault[1]);
        $infoLevelBerikutnyaTampil = $levelTampil < $maxLevelTampil
            ? ($infoLevelBerikutnya ?? ($daftarLevelDefault[$levelTampil + 1] ?? null))
            : null;

        $xpMenujuBerikutnyaTampil = 0;
        $persenLevelTampil = 100;

        if ($infoLevelBerikutnyaTampil) {
            $batasBawah = (int) ($infoLevelAktifTampil['min_xp'] ?? 0);
            $batasAtas = (int) ($infoLevelBerikutnyaTampil['min_xp'] ?? $maxXpTampil);
            $xpMenujuBerikutnyaTampil = max(0, $batasAtas - $xpTampil);
            $rentang = max(1, $batasAtas - $batasBawah);
            $persenLevelTampil = min(100, max(0, (int) round((($xpTampil - $batasBawah) / $rentang) * 100)));
        }
    @endphp

    <style>
        .level-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .level-banner::after {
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
        .level-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }
        .level-item-aktif {
            border: 2px solid #212529 !important;
            background-color: #f8fafc !important;
        }
    </style>

    <!-- Header Halaman Level -->
    <div class="level-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Tingkatan & Level Belajar</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-arrow-left me-1"></i>Kembali Ke Dasbor
            </a>
        </div>
    </div>

    <!-- Kartu Status Level Saat Ini -->
    <div class="level-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <div class="text-muted small fw-semibold text-uppercase">Level Aktif</div>
                <h3 class="fw-bold text-dark mb-1 mt-1">
                    Level {{ $levelTampil }} — {{ $infoLevelAktifTampil['nama'] }}
                </h3>
                <p class="text-muted small mb-0">{{ $infoLevelAktifTampil['deskripsi'] }}</p>
            </div>
            <div class="text-md-end">
                <span class="badge bg-dark px-3 py-2 rounded-pill fs-6">{{ $xpTampil }} / {{ $maxXpTampil }} XP</span>
                @if ($levelTampil >= $maxLevelTampil)
                    <div class="small fw-semibold text-success mt-1">Level Maksimum Tercapai</div>
                @endif
            </div>
        </div>

        <div class="progress rounded-pill" style="height: 12px; background-color: #e2e8f0;">
            <div class="progress-bar bg-dark rounded-pill js-level-bar"
                 role="progressbar"
                 data-persen="{{ $persenLevelTampil }}"
                 aria-valuenow="{{ $persenLevelTampil }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>

        <div class="d-flex justify-content-between text-muted small mt-2">
            <span>XP saat ini: {{ $xpTampil }} XP (Level {{ $levelTampil }})</span>
            <span>
                @if ($infoLevelBerikutnyaTampil)
                    Butuh {{ $xpMenujuBerikutnyaTampil }} XP lagi menuju Level {{ $infoLevelBerikutnyaTampil['level'] }} ({{ $infoLevelBerikutnyaTampil['min_xp'] }} XP)
                @else
                    Kamu sudah berada di batas tertinggi (Level {{ $maxLevelTampil }})
                @endif
            </span>
        </div>
    </div>

    <!-- Daftar 5 Level -->
    <div class="level-card p-4 mb-4">
        <h5 class="fw-bold text-dark mb-3">
            <i class=" me-2 text-warning"></i>Jenjang Level (Maksimal Level {{ $maxLevelTampil }})
        </h5>

        <div class="row g-3">
            @foreach ($daftarLevelTampil as $lvl)
                @php
                    $isAktif = ((int) $lvl['level'] === $levelTampil);
                    $isTercapai = ($xpTampil >= (int) $lvl['min_xp']);
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="p-3 rounded-3 border h-100 d-flex flex-column justify-content-between {{ $isAktif ? 'level-item-aktif' : 'bg-white' }}">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge {{ $isAktif ? 'bg-dark' : 'bg-secondary' }}">
                                    Level {{ $lvl['level'] }}{{ (int) $lvl['level'] === $maxLevelTampil ? ' (Max)' : '' }}
                                </span>

                                @if ($isAktif)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                        Level Kamu
                                    </span>
                                @elseif ($isTercapai)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                        Terbuka
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border rounded-pill">
                                        Terkunci
                                    </span>
                                @endif
                            </div>

                            <h6 class="fw-bold text-dark mb-1">{{ $lvl['nama'] }}</h6>
                            <p class="text-muted small mb-3">{{ $lvl['deskripsi'] }}</p>
                        </div>

                        <div class="pt-2 border-top small fw-semibold text-dark">
                            Syarat XP: {{ $lvl['min_xp'] }} – {{ $lvl['max_xp'] }} XP
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-level-bar').forEach(function (bar) {
                const nilai = Math.min(100, Math.max(0, Number(bar.dataset.persen || 0)));
                bar.style.width = nilai + '%';
            });
        });
    </script>
@endsection