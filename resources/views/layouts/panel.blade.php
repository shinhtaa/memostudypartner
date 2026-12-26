<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Dasbor Belajar Memo's Study Partner" />
        <meta name="author" content="Memo's Study Partner" />
        <title>Dasbor - Memo's Study Partner</title>
        <link rel="icon" type="image/png" href="{{ asset('asset_depan/assets/img/shortlogo.png') }}?v=2" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{ asset('asset_dasbor/css/styles.css') }}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        <style>
            html, body {
                font-size: 13.5px;
            }

            .sb-topnav.navbar-dark.bg-dark {
                background: #212529 !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                height: 62px !important;
                padding-right: 0.75rem;
            }
            .sb-topnav .navbar-brand {
                width: 175px !important;
                height: 100% !important;
                padding-left: 0.9rem !important;
                padding-right: 0 !important;
                margin-right: 0 !important;
                overflow: visible !important;
            }
            .sb-topnav .navbar-brand img {
                width: 142px !important;
                height: auto !important;
                transform: none !important;
            }
            #sidebarToggle {
                width: 50px;
                height: 36px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                margin-left: 0 !important;
                margin-right: 0.5rem !important;
                flex-shrink: 0;
            }
            @media (min-width: 992px) {
                .sb-topnav .navbar-brand {
                    width: 197px !important;
                }
                #sidebarToggle {
                    width: 40px;
                    margin-right: 0.75rem !important;
                }
            }
            .sb-sidenav-dark {
                background: #212529 !important;
                border-right: 1px solid rgba(255, 255, 255, 0.08);
            }
            .sb-sidenav-dark .sb-sidenav-menu .sb-sidenav-menu-heading {
                color: #9ca3af !important;
                font-size: 0.68rem;
                font-weight: 700;
                letter-spacing: 0.9px;
                padding: 1.1rem 1.1rem 0.45rem;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link {
                color: #d1d5db !important;
                margin: 4px 10px;
                padding: 8.5px 12px;
                border-radius: 9px;
                font-size: 0.86rem;
                font-weight: 500;
                transition: background-color 0.15s ease, color 0.15s ease;
                display: flex;
                align-items: center;
                gap: 10px;
                white-space: nowrap;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link > span {
                white-space: nowrap;
                min-width: fit-content;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link .sb-nav-link-icon {
                color: #9ca3af !important;
                margin-right: 0 !important;
                width: 18px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: color 0.15s ease;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link:hover {
                color: #ffffff !important;
                background-color: rgba(255, 255, 255, 0.08);
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link:hover .sb-nav-link-icon {
                color: #ffffff !important;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link.active {
                color: #ffffff !important;
                background-color: rgba(255, 255, 255, 0.14);
                font-weight: 600;
            }
            .sb-sidenav-dark .sb-sidenav-menu .nav-link.active .sb-nav-link-icon {
                color: #ffffff !important;
            }
            .sb-sidenav-dark .sb-sidenav-footer {
                background-color: rgba(255, 255, 255, 0.04) !important;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
                padding: 11px 14px;
            }
            .sidebar-user-avatar {
                width: 32px;
                height: 32px;
                border-radius: 9px;
                background-color: rgba(255, 255, 255, 0.14);
                color: #ffffff;
                font-weight: 700;
                font-size: 0.82rem;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                overflow: hidden;
            }
            .navbar-user-avatar {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background-color: rgba(255, 255, 255, 0.14);
                color: #ffffff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                overflow: hidden;
            }
            .sidebar-user-avatar img,
            .navbar-user-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            #layoutSidenav_content {
                background-color: #f8fafc;
            }
            #layoutSidenav_content main .container-fluid {
                padding: 1rem 1.5rem !important;
            }
            #layoutSidenav_content .mt-4 {
                margin-top: 0.5rem !important;
            }
            #layoutSidenav_content .mb-4 {
                margin-bottom: 1rem !important;
            }
            #layoutSidenav_content h2 {
                font-size: 1.45rem !important;
            }
            #layoutSidenav_content .table th {
                font-size: 0.82rem;
                padding-top: 0.65rem;
                padding-bottom: 0.65rem;
            }
            #layoutSidenav_content .table td {
                font-size: 0.86rem;
                padding-top: 0.6rem !important;
                padding-bottom: 0.6rem !important;
            }
            #layoutSidenav_content .btn-sm {
                padding: 0.28rem 0.6rem;
                font-size: 0.78rem;
            }
            #globalNavbarSearch {
                height: 34px;
                font-size: 0.84rem;
            }
            #globalNavbarSearch::placeholder {
                color: rgba(255, 255, 255, 0.55);
                font-size: 0.82rem;
            }
            #globalNavbarSearch:focus {
                background-color: rgba(255, 255, 255, 0.16) !important;
                box-shadow: none;
            }
            #btnNavbarSearch {
                height: 34px;
                padding-top: 0;
                padding-bottom: 0;
                font-size: 0.82rem;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        @php
            $panelUser = Auth::user();
            $isProfilPage = request()->routeIs('profil*') || request()->is('profil*');
            $isFormPage = request()->routeIs(
                'admin.materi.create',
                'admin.materi.edit',
                'admin.soal.create',
                'admin.soal.edit'
            ) || request()->is(
                'admin/materi/create',
                'admin/materi/*/edit',
                'admin/soal/create',
                'admin/soal/*/edit'
            );

            $isDashboardHome = request()->routeIs('home') || request()->is('home');
            $isAdminDashboard = $panelUser && $panelUser->role === 'admin' && $isDashboardHome;
            $isSiswaDashboard = $panelUser && $panelUser->role !== 'admin' && $isDashboardHome;

            $isModulDetailPage = (request()->routeIs('modul.*') || request()->is('modul/*'))
                && !(request()->routeIs('modul.index') || request()->is('modul'));
            $isKuisUtamaPage = request()->routeIs('*kuis*utama*', '*kuis-utama*', '*ujian*')
                || request()->is('*kuis-utama*', '*kuis/utama*', '*kuis_utama*');
            $isRemedialPage = request()->routeIs('*remedial*') || request()->is('*remedial*');
            $isKuisBabHasilPage = request()->routeIs('*kuis*bab*hasil*', '*kuis-bab*hasil*', '*hasil*kuis*bab*', '*hasil-kuis-bab*')
                || request()->is('*kuis-bab*hasil*', '*kuis/bab/*/hasil*', '*hasil-kuis-bab*');
            $isKuisBabPage = request()->routeIs('*kuis*bab*', '*kuis-bab*', '*bab*kuis*')
                || request()->is('*kuis-bab*', '*kuis/bab*');
            $isMemoPage = request()->routeIs('memo*') || request()->is('memo*');
            $isProgressMemoPage = request()->routeIs('memo.progress*', 'progress.memo*', '*progress*memo*')
                || request()->is('progress-memo*', '*progress-memo*');
            $isLevelPage = request()->routeIs('level*') || request()->is('level*');
            $isNilaiPage = request()->routeIs('nilai*') || request()->is('nilai*');
            $isXpPage = request()->routeIs('progress*', '*xp*') || request()->is('progress*', '*xp*');

            $hideNavbarSearch = $isProfilPage
                || $isFormPage
                || $isAdminDashboard
                || $isSiswaDashboard
                || $isModulDetailPage
                || $isKuisUtamaPage
                || $isRemedialPage
                || $isKuisBabHasilPage
                || $isKuisBabPage
                || $isMemoPage
                || $isProgressMemoPage
                || $isLevelPage
                || $isNilaiPage
                || $isXpPage;

            $urlDasbor = Route::has('home') ? route('home') : url('/home');
            $urlModul = Route::has('modul') ? route('modul') : url('/modul');
            $urlMemo = Route::has('memo.index')
                ? route('memo.index')
                : (Route::has('memo') ? route('memo') : url('/memo'));
            $urlProgressMemo = Route::has('memo.progress')
                ? route('memo.progress')
                : (Route::has('progress.memo') ? route('progress.memo') : url('/progress-memo'));
            $urlNilai = Route::has('nilai') ? route('nilai') : url('/nilai');
            $urlXp = Route::has('progress') ? route('progress') : url('/progress');
            $urlLevel = Route::has('level') ? route('level') : url('/level');
            $urlProfil = Route::has('profil') ? route('profil') : url('/profil');

            $memoTerbuka = false;
            if ($panelUser && $panelUser->role !== 'admin') {
                $babEmpat = \App\Models\Materi::whereBetween('urutan_bab', [1, 4])
                    ->orderBy('urutan_bab', 'asc')
                    ->get();

                $progresMap = collect();
                if (\Illuminate\Support\Facades\Schema::hasTable('progres_moduls')) {
                    $progresMap = \Illuminate\Support\Facades\DB::table('progres_moduls')
                        ->where('user_id', $panelUser->id)
                        ->get()
                        ->keyBy(fn ($r) => (int) $r->materi_id);
                }

                $bacaSess = array_map('intval', (array) session('modul_sudah_baca_ids', []));
                $lulusSess = array_map('intval', (array) session('kuis_bab_lulus_ids', []));

                $tuntasCount = 0;
                foreach ($babEmpat as $b) {
                    $idB = (int) $b->id;
                    $rowB = $progresMap->get($idB);
                    $bacaOk = in_array($idB, $bacaSess, true)
                        || ($rowB && \Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'sudah_baca') && !empty($rowB->sudah_baca))
                        || ($rowB && !empty($rowB->lulus));
                    $kuis100Ok = in_array($idB, $lulusSess, true)
                        || ($rowB && !empty($rowB->lulus) && (
                            !\Illuminate\Support\Facades\Schema::hasColumn('progres_moduls', 'nilai')
                            || !isset($rowB->nilai)
                            || (int) $rowB->nilai >= 100
                        ));
                    if ($bacaOk && $kuis100Ok) {
                        $tuntasCount++;
                    }
                }
                $memoTerbuka = ($babEmpat->count() >= 4) && ($tuntasCount >= 4);
            }
        @endphp

        <!-- Bilah Navigasi Atas -->
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand d-flex align-items-center" href="{{ $urlDasbor }}">
                <img src="{{ asset('asset_depan/assets/img/longlogo.png') }}" alt="Memo's Study Partner">
            </a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 text-white-50" id="sidebarToggle" type="button" aria-label="Buka atau tutup bilah samping">
                <i class="fas fa-bars"></i>
            </button>

            @unless ($hideNavbarSearch)
                @php
                    if (request()->routeIs('admin.siswa.*')) {
                        $searchPlaceholder = 'Cari nama atau email siswa...';
                        $searchTargetUrl = route('admin.siswa.index');
                    } elseif (request()->routeIs('admin.soal.*')) {
                        $searchPlaceholder = 'Cari soal atau kunci jawaban...';
                        $searchTargetUrl = route('admin.soal.index');
                    } elseif (request()->routeIs('admin.materi.*')) {
                        $searchPlaceholder = 'Cari bab atau judul materi...';
                        $searchTargetUrl = route('admin.materi.index');
                    } elseif (request()->routeIs('modul*') || request()->is('modul*')) {
                        $searchPlaceholder = 'Cari modul atau bab materi...';
                        $searchTargetUrl = $urlModul;
                    } elseif (request()->routeIs('memo.progress*') || request()->is('progress-memo*')) {
                        $searchPlaceholder = 'Cari progress atau bab Memo...';
                        $searchTargetUrl = $urlProgressMemo;
                    } elseif (request()->routeIs('memo*') || request()->is('memo*')) {
                        $searchPlaceholder = 'Cari topik atau bab diskusi...';
                        $searchTargetUrl = $urlMemo;
                    } elseif (request()->routeIs('nilai*') || request()->is('nilai*')) {
                        $searchPlaceholder = 'Cari nilai atau bab materi...';
                        $searchTargetUrl = $urlNilai;
                    } elseif (request()->routeIs('progress') || request()->is('progress')) {
                        $searchPlaceholder = 'Cari riwayat XP atau bab...';
                        $searchTargetUrl = $urlXp;
                    } elseif (request()->routeIs('level*') || request()->is('level*')) {
                        $searchPlaceholder = 'Cari level atau syarat XP...';
                        $searchTargetUrl = $urlLevel;
                    } else {
                        $searchPlaceholder = $panelUser->role === 'admin'
                            ? 'Cari materi, soal, atau siswa...'
                            : 'Cari materi sejarah...';
                        $searchTargetUrl = $urlModul;
                    }
                @endphp

                <!-- Kotak Pencarian Atas -->
                <form class="d-none d-md-inline-block form-inline ms-auto me-3 my-2 my-md-0"
                      action="{{ $searchTargetUrl }}"
                      method="GET"
                      id="navbarSearchForm">
                    <div class="input-group">
                        <input class="form-control border-0 bg-white bg-opacity-10 text-white"
                               id="globalNavbarSearch"
                               name="q"
                               type="text"
                               value="{{ request('q') }}"
                               placeholder="{{ $searchPlaceholder }}"
                               aria-label="{{ $searchPlaceholder }}"
                               aria-describedby="btnNavbarSearch"
                               autocomplete="off"
                               style="border-top-left-radius: 9px; border-bottom-left-radius: 9px; min-width: 215px;" />
                        <button class="btn btn-light px-3" id="btnNavbarSearch" type="submit" style="border-top-right-radius: 9px; border-bottom-right-radius: 9px;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            @endunless

            <!-- Menu Pengguna -->
            <ul class="navbar-nav {{ $hideNavbarSearch ? 'ms-auto' : 'ms-auto ms-md-0' }} me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="navbar-user-avatar">
                            @if ($panelUser->foto)
                                <img src="{{ asset('storage/' . $panelUser->foto) }}" alt="{{ $panelUser->name }}">
                            @else
                                <i class="fas fa-user fa-fw text-white small"></i>
                            @endif
                        </span>
                        <span class="d-none d-sm-inline small fw-semibold">{{ $panelUser->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item py-2" href="{{ $urlProfil }}">
                                <i class="fas fa-id-badge me-2 text-secondary"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Keluar Akun
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>

        <div id="layoutSidenav">
            <!-- Bilah Menu Samping -->
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            @if ($panelUser->role === 'admin')
                                @php
                                    $adminMenus = [
                                        ['Dasbor', $urlDasbor, request()->routeIs('home') || request()->is('home'), '<rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>'],
                                        ['Kelola Bab Materi', route('admin.materi.index'), request()->routeIs('admin.materi.*') || request()->is('admin/materi*'), '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>'],
                                        ['Kelola Bank Soal', route('admin.soal.index'), request()->routeIs('admin.soal.*') || request()->is('admin/soal*'), '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line>'],
                                        ['Data & Nilai Siswa', Route::has('admin.siswa.index') ? route('admin.siswa.index') : url('/admin/siswa'), request()->routeIs('admin.siswa.*') || request()->is('admin/siswa*'), '<path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>'],
                                    ];
                                @endphp

                                <div class="sb-sidenav-menu-heading">PANEL PENGELOLA</div>
                                @foreach ($adminMenus as $adminMenu)
                                    <a class="nav-link {{ $adminMenu[2] ? 'active' : '' }}" href="{{ $adminMenu[1] }}">
                                        <div class="sb-nav-link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                {!! $adminMenu[3] !!}
                                            </svg>
                                        </div>
                                        <span>{{ $adminMenu[0] }}</span>
                                    </a>
                                @endforeach
                            @else
                                @php
                                    $menus = [
                                        [
                                            'label' => 'Dasbor',
                                            'url' => $urlDasbor,
                                            'active' => request()->routeIs('home') || request()->is('home'),
                                            'icon' => 'M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z',
                                            'locked' => false,
                                        ],
                                        [
                                            'label' => 'Modul',
                                            'url' => $urlModul,
                                            'active' => request()->routeIs('modul*') || request()->is('modul*'),
                                            'icon' => 'M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z',
                                            'locked' => false,
                                        ],
                                        [
                                            'label' => 'Memo',
                                            'url' => $urlMemo,
                                            'active' => (request()->routeIs('memo.index') || request()->routeIs('memo') || request()->is('memo')) && !(request()->routeIs('memo.progress*') || request()->is('progress-memo*')),
                                            'icon' => 'M12 8V4H8 M6 8h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2Z M2 14h2 M20 14h2 M15 13v2 M9 13v2',
                                            'locked' => !$memoTerbuka,
                                        ],
                                        [
                                            'label' => 'Progress Memo',
                                            'url' => $urlProgressMemo,
                                            'active' => request()->routeIs('memo.progress*') || request()->is('progress-memo*'),
                                            'icon' => 'M9 11l3 3L22 4 M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11',
                                            'locked' => false,
                                        ],
                                        [
                                            'label' => 'Nilai',
                                            'url' => $urlNilai,
                                            'active' => request()->routeIs('nilai*') || request()->is('nilai*'),
                                            'icon' => 'M12 15l-2 5l9-11h-5l2-5l-9 11h5z',
                                            'locked' => false,
                                        ],
                                        [
                                            'label' => 'XP',
                                            'url' => $urlXp,
                                            'active' => request()->routeIs('progress') || request()->is('progress'),
                                            'icon' => 'M22 7l-8.5 8.5-5-5L2 17 M16 7h6v6',
                                            'locked' => false,
                                        ],
                                        [
                                            'label' => 'Level',
                                            'url' => $urlLevel,
                                            'active' => request()->routeIs('level*') || request()->is('level*'),
                                            'icon' => 'M17 11l-5-5-5 5 M17 18l-5-5-5 5',
                                            'locked' => false,
                                        ],
                                    ];
                                @endphp

                                <div class="sb-sidenav-menu-heading">MENU BELAJAR</div>
                                @foreach ($menus as $menu)
                                    @php
                                        $isLocked = !empty($menu['locked']);
                                    @endphp
                                    <a class="nav-link {{ $menu['active'] ? 'active' : '' }}"
                                       href="{{ $menu['url'] }}"
                                       @if ($isLocked) title="Baca dan selesaikan semua kuis terlebih dahulu untuk membuka menu Memo" @endif>
                                        <div class="sb-nav-link-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="{{ $menu['icon'] }}" />
                                            </svg>
                                        </div>
                                        <span class="flex-grow-1">{{ $menu['label'] }}</span>
                                        @if ($isLocked)
                                            <i class="fas fa-lock text-white-50" style="font-size: 0.72rem;"></i>
                                        @endif
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <!-- Footer Profil Bilah Samping -->
                    <div class="sb-sidenav-footer">
                        <div class="d-flex align-items-center gap-2">
                            <div class="sidebar-user-avatar">
                                @if ($panelUser->foto)
                                    <img src="{{ asset('storage/' . $panelUser->foto) }}" alt="{{ $panelUser->name }}">
                                @else
                                    {{ strtoupper(substr($panelUser->name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="overflow-hidden">
                                <div class="text-white fw-semibold text-truncate" style="font-size: 0.82rem;">
                                    {{ $panelUser->name }}
                                </div>
                                <div class="text-white-50 text-uppercase" style="font-size: 0.64rem; letter-spacing: 0.5px;">
                                    {{ $panelUser->role === 'admin' ? 'Guru / Pengelola' : 'Siswa Kelas 11' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Wadah Isi Halaman -->
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid p-4">
                        @yield('isi_halaman')
                    </div>
                </main>
                <footer class="py-3 bg-white border-top mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Hak Cipta &copy; Memo's Study Partner 2026</div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <!-- Skrip Templat -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('asset_dasbor/js/scripts.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('asset_dasbor/assets/demo/chart-area-demo.js') }}"></script>
        <script src="{{ asset('asset_dasbor/assets/demo/chart-bar-demo.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="{{ asset('asset_dasbor/js/datatables-simple-demo.js') }}"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('globalNavbarSearch');
                const searchForm = document.getElementById('navbarSearchForm');
                const searchBtn = document.getElementById('btnNavbarSearch');
                if (!searchInput || !searchForm) return;

                function filterVisibleTables(keyword) {
                    const query = keyword.toLowerCase().trim();
                    const rows = document.querySelectorAll('main table tbody tr');
                    if (!rows.length) return false;

                    let adaBarisData = false;
                    rows.forEach(function (row) {
                        if (row.querySelector('td[colspan]')) return;
                        adaBarisData = true;
                        const text = row.textContent.toLowerCase();
                        row.style.display = (query === '' || text.includes(query)) ? '' : 'none';
                    });

                    return adaBarisData;
                }

                searchForm.addEventListener('submit', function (e) {
                    const adaTabel = filterVisibleTables(searchInput.value);
                    if (adaTabel) {
                        e.preventDefault();
                    }
                });

                if (searchBtn) {
                    searchBtn.addEventListener('click', function (e) {
                        const adaTabel = filterVisibleTables(searchInput.value);
                        if (adaTabel) {
                            e.preventDefault();
                        }
                    });
                }

                if (searchInput.value.trim() !== '') {
                    filterVisibleTables(searchInput.value);
                }
            });
        </script>
    </body>
</html>