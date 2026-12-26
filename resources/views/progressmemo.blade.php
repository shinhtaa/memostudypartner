@extends('layouts.panel')

@section('isi_halaman')
    @php
        $hasilProgress = $hasilProgress ?? null;
        $riwayatPembelajaran = $riwayatPembelajaran ?? [];
        $daftarBab = $daftarBab ?? collect();

        $indikator = $hasilProgress['indikator'] ?? [];
        $skorMemo = (int) ($hasilProgress['skor_pemahaman_memo'] ?? ($indikator['skor_pemahaman_memo'] ?? 0));
        $skorSiswa = (int) ($hasilProgress['skor_pemahaman_siswa'] ?? ($indikator['skor_pemahaman_siswa'] ?? 0));
        $xpDidapat = (int) ($hasilProgress['xp_didapat'] ?? ($indikator['xp_didapat'] ?? 0));

        $babLemah = $hasilProgress['bab_lemah'] ?? ($indikator['bab_lemah'] ?? '');
        $catatanMemo = $indikator['tingkat_pemahaman'] ?? 'Belum ada evaluasi pemahaman Memo.';
        $catatanSiswa = $indikator['hasil_evaluasi'] ?? 'Belum ada evaluasi pemahaman siswa.';
        $rekomendasiBelajar = $indikator['rekomendasi_belajar'] ?? 'Mulai sesi diskusi bersama Memo untuk mendapatkan rekomendasi materi.';

        $penilaianBab = collect($hasilProgress['penilaian_bab'] ?? []);

        $listRiwayat = array_values($riwayatPembelajaran);
        $batasRiwayatAwal = 2;
        $jumlahRiwayatSisa = max(0, count($listRiwayat) - $batasRiwayatAwal);
    @endphp

    <style>
        .pm-header-banner {
            background-color: #212529;
            border-radius: 16px;
            padding: 28px 32px;
            color: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(33, 37, 41, 0.18);
            position: relative;
            overflow: hidden;
        }
        .pm-header-banner::after {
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
        .pm-grid-2x2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .pm-card-putih {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px 20px;
            color: #212529;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .pm-card-putih:hover {
            border-color: #cbd5e1;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
        }
        .pm-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .pm-num {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #212529;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pm-title {
            font-size: 0.96rem;
            font-weight: 700;
            color: #111827;
            margin: 0 0 2px 0;
        }
        .pm-sub {
            font-size: 0.76rem;
            color: #6b7280;
            margin: 0;
        }
        .pm-skor {
            font-size: 1.05rem;
            font-weight: 800;
            color: #111827;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 4px 10px;
            flex-shrink: 0;
        }
        .pm-isi {
            background: #f8fafc;
            border: 1px solid #edf2f7;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.88rem;
            font-weight: 500;
            color: #1f2937;
            line-height: 1.55;
            white-space: pre-line;
        }
        .pm-bab-lemah-tag {
            display: inline-block;
            margin-bottom: 8px;
            padding: 4px 10px;
            border-radius: 8px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 0.76rem;
            font-weight: 700;
        }
        .pm-riwayat-stack {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .pm-riwayat-item {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 10px 12px;
        }
        .pm-riwayat-item.pm-fade {
            -webkit-mask-image: linear-gradient(to bottom, #000 0%, rgba(0,0,0,0.15) 100%);
            mask-image: linear-gradient(to bottom, #000 0%, rgba(0,0,0,0.15) 100%);
        }
        .pm-riwayat-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 0.72rem;
            color: #6b7280;
            margin-bottom: 3px;
        }
        .pm-riwayat-judul {
            font-size: 0.86rem;
            font-weight: 600;
            color: #111827;
        }
        .pm-riwayat-toggle {
            margin-top: 10px;
            width: 100%;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #212529;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 10px;
            padding: 8px 12px;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .pm-riwayat-toggle:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }
        .pm-bab-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .pm-bab-item {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 14px;
        }
        .pm-bab-item.is-lemah {
            border-color: #fecaca;
            background: #fffafa;
        }
        .pm-bab-item.is-belum {
            opacity: 0.75;
        }
        .pm-bab-judul {
            font-size: 0.86rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }
        .pm-badge-skor {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 700;
            border-radius: 8px;
            padding: 3px 9px;
            margin-right: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #111827;
        }
        .pm-badge-belum {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 3px 9px;
            background: #f3f4f6;
            color: #6b7280;
        }
        .pm-bab-catatan {
            font-size: 0.8rem;
            color: #374151;
            line-height: 1.5;
            margin-top: 8px;
        }
        @media (max-width: 991.98px) {
            .pm-grid-2x2,
            .pm-bab-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Header Banner Progress Memo -->
    <div class="pm-header-banner mt-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="letter-spacing: -0.5px;">Evaluasi &amp; Progres Belajar Bersama Memo</h2>
            @if (!empty($hasilProgress['waktu_selesai']))
                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.65);">
                    Sesi terakhir: {{ $hasilProgress['waktu_selesai'] }}
                    @if (!empty($hasilProgress['durasi_belajar']))
                        • {{ $hasilProgress['durasi_belajar'] }}
                    @endif
                </div>
            @endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ Route::has('memo.index') ? route('memo.index') : url('/memo') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3 shadow-sm">
                <i class="fas fa-comments me-1"></i> Chat Lagi
            </a>
            <a href="{{ Route::has('home') ? route('home') : url('/home') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                <i class="fas fa-arrow-left me-1"></i> Kembali Ke Dasbor
            </a>
        </div>
    </div>

    <!-- 4 Card -->
    <div class="pm-grid-2x2 mb-4">
        <div class="pm-card-putih">
            <div>
                <div class="pm-card-head">
                    <div class="d-flex align-items-start gap-2">
                        <span class="pm-num">1</span>
                        <div>
                            <h5 class="pm-title">Pemahaman Memo</h5>
                            <p class="pm-sub">Sejauh mana Memo paham materi.</p>
                        </div>
                    </div>
                    <span class="pm-skor">{{ $skorMemo }}/100</span>
                </div>
            </div>
            <div class="pm-isi">{{ $catatanMemo }}</div>
        </div>

        <div class="pm-card-putih">
            <div>
                <div class="pm-card-head">
                    <div class="d-flex align-items-start gap-2">
                        <span class="pm-num">2</span>
                        <div>
                            <h5 class="pm-title">Pemahaman Siswa (Guru)</h5>
                            <p class="pm-sub">Kualitas penjelasan • +{{ $xpDidapat }} XP</p>
                        </div>
                    </div>
                    <span class="pm-skor">{{ $skorSiswa }}/100</span>
                </div>
            </div>
            <div class="pm-isi">{{ $catatanSiswa }}</div>
        </div>

        <div class="pm-card-putih">
            <div>
                <div class="pm-card-head">
                    <div class="d-flex align-items-start gap-2">
                        <span class="pm-num">3</span>
                        <div>
                            <h5 class="pm-title">Rekomendasi Materi</h5>
                            <p class="pm-sub">Bab lemah &amp; topik yang perlu dipelajari lagi.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pm-isi">
                @if (!empty($babLemah) && $babLemah !== 'Belum teridentifikasi')
                    <div class="pm-bab-lemah-tag">Bab Lemah: {{ $babLemah }}</div>
                    <div>{{ $rekomendasiBelajar }}</div>
                @else
                    {{ $rekomendasiBelajar }}
                @endif
            </div>
        </div>

        <div class="pm-card-putih">
            <div>
                <div class="pm-card-head">
                    <div class="d-flex align-items-start gap-2">
                        <span class="pm-num">4</span>
                        <div>
                            <h5 class="pm-title">Riwayat Sesi</h5>
                            <p class="pm-sub">Sesi belajar yang tersimpan.</p>
                        </div>
                    </div>
                </div>
            </div>

            @if (!empty($listRiwayat))
                <div class="pm-riwayat-stack">
                    @foreach ($listRiwayat as $i => $item)
                        @php
                            $kelasItem = '';
                            if ($i >= $batasRiwayatAwal) {
                                $kelasItem = 'pm-riwayat-extra d-none';
                            } elseif ($i === $batasRiwayatAwal - 1 && $jumlahRiwayatSisa > 0) {
                                $kelasItem = 'pm-fade pm-riwayat-pudar';
                            }
                        @endphp
                        <div class="pm-riwayat-item {{ $kelasItem }}">
                            <div class="pm-riwayat-meta">
                                <span>{{ $item['waktu'] ?? '-' }}</span>
                                <span>{{ $item['durasi'] ?? '-' }}</span>
                            </div>
                            <div class="pm-riwayat-judul">{{ $item['materi'] ?? ($item['bab'] ?? '-') }}</div>
                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">
                                Siswa {{ $item['nilai_siswa'] ?? 0 }}/100 • Memo {{ $item['skor_memo'] ?? 0 }}/100 • +{{ $item['xp'] ?? 0 }} XP
                            </div>
                            @if (!empty($item['bab_lemah']) && $item['bab_lemah'] !== 'Belum teridentifikasi')
                                <div class="small text-danger mt-1" style="font-size: 0.75rem;">
                                    Bab lemah: {{ $item['bab_lemah'] }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($jumlahRiwayatSisa > 0)
                    <button type="button"
                            class="pm-riwayat-toggle"
                            id="pm-riwayat-toggle"
                            data-sisa="{{ $jumlahRiwayatSisa }}"
                            aria-expanded="false">
                        Lihat {{ $jumlahRiwayatSisa }} sesi lainnya
                    </button>
                @endif
            @else
                <div class="pm-isi">Belum ada riwayat sesi tersimpan.</div>
            @endif
        </div>
    </div>

    <!-- Penilaian Per Bab -->
    <div class="pm-card-putih mb-4">
        <div class="pm-card-head">
            <div class="d-flex align-items-start gap-2">
                <span class="pm-num">5</span>
                <div>
                    <h5 class="pm-title">Penilaian Per Bab</h5>
                    <p class="pm-sub">Skor Pak/Bu dan Memo untuk setiap bab pada sesi terakhir.</p>
                </div>
            </div>
        </div>

        @if ($penilaianBab->isEmpty())
            <div class="pm-isi">Belum ada penilaian per bab. Selesaikan satu sesi dengan klik End Chat.</div>
        @else
            <div class="pm-bab-grid">
                @foreach ([1, 2, 3, 4] as $n)
                    @php
                        $b = $penilaianBab->firstWhere('bab', $n);
                        $dibahas = $b && !empty($b['dibahas']);
                        $babModel = $daftarBab->firstWhere('urutan_bab', $n);
                        $isLemah = $dibahas && !empty($babLemah) && stripos($babLemah, 'Bab ' . $n) !== false;
                    @endphp
                    <div class="pm-bab-item {{ $isLemah ? 'is-lemah' : '' }} {{ $dibahas ? '' : 'is-belum' }}">
                        <div class="pm-bab-judul">
                            Bab {{ $n }}@if ($babModel): {{ $babModel->judul_bab }}@endif
                        </div>

                        @if ($dibahas)
                            <span class="pm-badge-skor">Siswa {{ $b['skor_siswa'] }}/100</span>
                            <span class="pm-badge-skor">Memo {{ $b['skor_memo'] }}/100</span>
                            @if ($isLemah)
                                <span class="pm-bab-lemah-tag mb-0">Perlu diulang</span>
                            @endif
                            @if (!empty($b['catatan']))
                                <div class="pm-bab-catatan">{{ $b['catatan'] }}</div>
                            @endif
                        @else
                            <span class="pm-badge-belum">Belum dibahas pada sesi ini</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tombol = document.getElementById('pm-riwayat-toggle');
            if (!tombol) return;

            const itemPudar = document.querySelector('.pm-riwayat-pudar');

            tombol.addEventListener('click', function () {
                const terbuka = tombol.getAttribute('aria-expanded') === 'true';

                document.querySelectorAll('.pm-riwayat-extra').forEach(function (el) {
                    el.classList.toggle('d-none', terbuka);
                });

                if (itemPudar) {
                    itemPudar.classList.toggle('pm-fade', terbuka);
                }

                tombol.setAttribute('aria-expanded', terbuka ? 'false' : 'true');
                tombol.textContent = terbuka
                    ? 'Lihat ' + tombol.dataset.sisa + ' sesi lainnya'
                    : 'Tampilkan lebih sedikit';
            });
        });
    </script>
@endsection