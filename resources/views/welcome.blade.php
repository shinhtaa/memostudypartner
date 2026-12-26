<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Memo's Study Partner - Platform Belajar Sejarah SMA Kelas 11 Berbasis AI" />
        <meta name="author" content="Memo's Study Partner" />
        <title>Memo's Study Partner</title>
        <link rel="icon" type="image/png" href="{{ asset('asset_depan/assets/img/shortlogo.png') }}?v=2" />
        <!-- Ikon Font Awesome -->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Huruf Google -->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- CSS Utama Templat -->
        <link href="{{ asset('asset_depan/css/styles.css') }}" rel="stylesheet" />
        <!-- Gaya Khusus Video Latar Banner Utama & Latar Ajakan Daftar -->
        <style>
            .masthead {
                position: relative;
                overflow: hidden;
                background: #000 !important;
            }
            .masthead-video {
                position: absolute;
                top: 50%;
                left: 50%;
                min-width: 100%;
                min-height: 100%;
                width: auto;
                height: auto;
                transform: translate(-50%, -50%);
                object-fit: cover;
                z-index: 0;
            }
            .masthead-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(to bottom, rgba(0, 0, 0, 0.35) 0%, rgba(0, 0, 0, 0.75) 75%, #000 100%);
                z-index: 1;
            }
            .masthead-content {
                position: relative;
                z-index: 2;
            }
            .signup-section {
                background: linear-gradient(to bottom, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.65) 75%, #000 100%), url("{{ asset('asset_depan/assets/img/bg-signup.jpg') }}") !important;
                background-position: center !important;
                background-repeat: no-repeat !important;
                background-size: cover !important;
            }

            :root {
                --bs-primary: #212529;
                --bs-primary-rgb: 33, 37, 41;
            }
            .btn-primary {
                background-color: #ffffff !important;
                background-image: none !important;
                border: 1px solid #ffffff !important;
                color: #212529 !important;
                font-weight: 700 !important;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35) !important;
                transition: background-color 0.15s ease-in-out, transform 0.15s ease-in-out !important;
            }
            .btn-primary:hover,
            .btn-primary:focus,
            .btn-primary:active {
                background-color: #e2e8f0 !important;
                background-image: none !important;
                border-color: #e2e8f0 !important;
                color: #000000 !important;
                transform: translateY(-2px);
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.45) !important;
            }
            .text-primary {
                color: #212529 !important;
            }
            a {
                color: #212529;
            }
            a:hover {
                color: #000000;
            }
            .contact-section .card hr {
                border-color: #212529 !important;
                opacity: 1;
            }
            #mainNav.navbar-shrink .nav-link:hover,
            #mainNav.navbar-shrink .nav-link.active {
                color: #212529 !important;
                border-bottom-color: #212529 !important;
            }
            #mainNav .navbar-toggler {
                color: #212529 !important;
                border-color: #212529 !important;
            }
        </style>
    </head>
    <body id="page-top">
        <!-- Bilah Navigasi -->
        <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#page-top">Memo's Study Partner</a>
                <button class="navbar-toggler navbar-toggler-right" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Buka navigasi">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                        <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="#signup">Kontak</a></li>
                        @auth
                            <li class="nav-item"><a class="nav-link fw-bold" href="{{ route('home') }}">Dasbor</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Banner Utama dengan Video -->
        <header class="masthead">
            <video class="masthead-video" autoplay muted loop playsinline>
                <source src="{{ asset('asset_depan/assets/img/videobanner.mp4') }}" type="video/mp4">
            </video>
            <div class="masthead-overlay"></div>
            <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center masthead-content">
                <div class="d-flex justify-content-center">
                    <div class="text-center">
                        <h1 class="mx-auto my-0 text-uppercase">Memo's Study Partner</h1>
                        <h2 class="text-white-50 mx-auto mt-2 mb-5">Kuasai Sejarah SMA Kelas 11 dengan metode mengajar terbalik bersama Memo, murid AI interaktifmu.</h2>
                        <a class="btn btn-primary" href="{{ route('login') }}">Mulai Belajar</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Tentang -->
        <section class="about-section text-center" id="about">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-8">
                        <h2 class="text-white mb-4">Belajar Aktif dengan Menjadi Guru</h2>
                        <p class="text-white-50">
                            Cara terbaik membuktikan pemahaman adalah dengan mengajarkannya kembali. Di Memo's Study Partner, kamu berperan sebagai guru yang menjelaskan materi Sejarah kepada Memo, dilengkapi evaluasi kuis adaptif dan sesi remedial otomatis.
                        </p>
                    </div>
                </div>
                <img class="img-fluid" src="{{ asset('asset_depan/assets/img/ipad.png') }}" alt="Pratinjau Aplikasi" />
            </div>
        </section>

        <!-- FAQ -->
        @php
            $faqs = [
                [
                    'q' => "Apa itu memo's study partner?",
                    'a' => "Memo's Study Partner adalah platform belajar Sejarah Kelas 11 SMA berbasis AI yang menggunakan metode Mastery Learning dan Reverse Teaching. Di sini kamu belajar secara interaktif lewat kuis adaptif, remedial otomatis, serta menguji pemahamanmu dengan cara berpura-pura menjadi guru bagi Memo (siswa AI).",
                ],
                [
                    'q' => 'Bedanya Memo dengan tempat belajar atau bimbel lain apa?',
                    'a' => 'Di tempat lain kamu cuma nonton video atau baca materi secara pasif. Di Memo, kamu berperan aktif mengajar. Lewat fitur AI Roleplay, Memo (AI) bertindak sebagai murid yang bertanya, dan kamu bertindak sebagai guru yang menerangkan. Selain itu, kalau nilai kuis kamu di bawah KKM, sistem gak bikin kamu ngulang dari awal, tapi otomatis membuatkan Kuis Remedial Adaptif khusus untuk materi yang belum kamu kuasai.',
                ],
                [
                    'q' => 'Gimana cara kerja fitur AI Roleplay?',
                    'a' => 'Dalam simulasi ini, Memo (AI) akan menjadi murid yang butuh penjelasan materi Sejarah. Tugas kamu adalah mengajar dan menerangkan konsep materi tersebut ke Memo. Kamu bisa menjelaskan lewat pengetikan teks biasa atau menggunakan masukan suara langsung (Speech-to-Text). Makin jelas kamu menerangkan sampai Memo paham, makin banyak XP yang kamu dapatkan.',
                ],
                [
                    'q' => 'Apakah memo bisa diakses gratis?',
                    'a' => 'Ya, kamu bisa mencoba semua fitur secara gratis.',
                ],
                [
                    'q' => 'Kalau nilai kuis saya di bawah KKM, apakah harus ngulang dari awal?',
                    'a' => 'Tidak perlu. Kamu gak perlu ngulang membaca seluruh modul atau mengerjakan kembali semua soal kuis dari awal. Sistem akan mendeteksi indikator soal mana saja yang salah, lalu otomatis memicu Kuis Remedial Adaptif yang khusus menguji sub-materi yang belum kamu pahami tersebut.',
                ],
                [
                    'q' => 'Gimana cara kerja Poin XP dan Level?',
                    'a' => 'Setiap kali kamu menyelesaikan modul, lulus kuis utama/remedial, atau berhasil mengajar Memo di fitur AI Roleplay, kamu bakal dapat Poin Pengalaman (XP). Akumulasi XP ini otomatis menaikkan Level Akun kamu.',
                ],
                [
                    'q' => 'Apakah harus download aplikasi di Play Store / App Store?',
                    'a' => 'Tidak perlu. Memo is Study Partner adalah aplikasi berbasis web (Web App). Kamu bisa langsung membukanya di peramban (browser) laptop tanpa perlu mengunduh aplikasi tambahan.',
                ],
                [
                    'q' => 'Kalau ada kendala teknis, harus hubungi ke mana?',
                    'a' => 'Kamu bisa langsung klik ikon WhatsApp di pojok kanan bawah layar untuk terhubung langsung dengan tim dukungan kami.',
                ],
            ];
        @endphp

        <section class="projects-section" id="faq" style="background-color: #f8fafc; padding: 6rem 0;">
            <style>
                #accordionFaq .accordion-item {
                    background-color: #ffffff;
                    border: 1px solid #e2e8f0;
                    border-radius: 14px !important;
                    margin-bottom: 14px;
                    overflow: hidden;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
                    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
                }
                #accordionFaq .accordion-item:hover {
                    border-color: #cbd5e1;
                    box-shadow: 0 10px 24px -6px rgba(0, 0, 0, 0.08);
                    transform: translateY(-2px);
                }
                #accordionFaq .accordion-button {
                    background-color: #ffffff;
                    color: #212529;
                    font-weight: 700;
                    font-size: 1.02rem;
                    padding: 1.25rem 1.5rem;
                    box-shadow: none !important;
                    display: flex;
                    align-items: center;
                    gap: 14px;
                    transition: background-color 0.2s ease, color 0.2s ease;
                }
                .faq-number {
                    width: 32px;
                    height: 32px;
                    border-radius: 9px;
                    background-color: #f1f5f9;
                    color: #212529;
                    font-size: 0.85rem;
                    font-weight: 700;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                    transition: background-color 0.2s ease, color 0.2s ease;
                }
                #accordionFaq .accordion-button:not(.collapsed) {
                    background-color: #212529;
                    background-image: none;
                    color: #ffffff;
                }
                #accordionFaq .accordion-button:not(.collapsed) .faq-number {
                    background-color: rgba(255, 255, 255, 0.14);
                    color: #ffffff;
                }
                #accordionFaq .accordion-button::after {
                    background-size: 1rem;
                    transition: transform 0.25s ease;
                }
                #accordionFaq .accordion-button:not(.collapsed)::after {
                    filter: brightness(0) invert(1);
                }
                #accordionFaq .accordion-body {
                    background-color: #ffffff;
                    color: #495057;
                    font-size: 0.96rem;
                    line-height: 1.75;
                    padding: 1.35rem 1.5rem 1.45rem 4.35rem;
                    border-top: 1px solid #f1f5f9;
                }
                @media (max-width: 576px) {
                    #accordionFaq .accordion-body {
                        padding: 1.25rem 1.35rem;
                    }
                }
            </style>

            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <h2 class="fw-bold mb-3" style="color: #212529; letter-spacing: -0.5px;">Pertanyaan yang Sering Diajukan</h2>
                    </div>
                </div>

                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-lg-9">
                        <div class="accordion" id="accordionFaq">
                            @foreach ($faqs as $index => $faq)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFaq{{ $index }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq{{ $index }}" aria-expanded="false" aria-controls="collapseFaq{{ $index }}">
                                            <span class="faq-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span>{{ $faq['q'] }}</span>
                                        </button>
                                    </h2>
                                    <div id="collapseFaq{{ $index }}" class="accordion-collapse collapse" aria-labelledby="headingFaq{{ $index }}" data-bs-parent="#accordionFaq">
                                        <div class="accordion-body">
                                            {{ $faq['a'] }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Ajakan Daftar -->
        <section class="signup-section" id="signup">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5">
                    <div class="col-md-10 col-lg-8 mx-auto text-center">
                        <i class="far fa-paper-plane fa-2x mb-2 text-white"></i>
                        <h2 class="text-white mb-5">Siap Mulai Belajar Sejarah?</h2>
                        <a class="btn btn-primary" href="{{ route('register') }}">Buat Akun Gratis</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kontak -->
        <section class="contact-section bg-black">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-book-open text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Materi</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50">Sejarah Indonesia SMA Kelas 11</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-envelope text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Email</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50"><a href="mailto:memostudypartner@gmail.com">memostudypartner@gmail.com</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card py-4 h-100">
                            <div class="card-body text-center">
                                <i class="fab fa-whatsapp text-primary mb-2"></i>
                                <h4 class="text-uppercase m-0">Hubungi Kami</h4>
                                <hr class="my-4 mx-auto" />
                                <div class="small text-black-50"><a href="https://wa.me/6281234567890" target="_blank">Chat WhatsApp Dukungan</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="social d-flex justify-content-center">
                    <a class="mx-2" href="https://x.com/memostudypartner" target="_blank" rel="noopener noreferrer"><i class="fab fa-twitter"></i></a>
                    <a class="mx-2" href="https://instagram.com/memostudypartner" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                    <a class="mx-2" href="https://tiktok.com/@memostudypartner" target="_blank" rel="noopener noreferrer"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </section>

        <!-- Kaki Halaman -->
        <footer class="footer bg-black small text-center text-white-50"><div class="container px-4 px-lg-5">Hak Cipta &copy; Memo's Study Partner 2026</div></footer>
        <!-- JavaScript Utama Bootstrap -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- JavaScript Tema -->
        <script src="{{ asset('asset_depan/js/scripts.js') }}"></script>
    </body>
</html>