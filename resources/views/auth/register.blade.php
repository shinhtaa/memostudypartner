<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar - Memo's Study Partner</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts & Styles bawaan proyekmu -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        .video-bg-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }
        .video-bg-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: grayscale(100%);
        }
        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.72);
            z-index: -1;
        }

        #radius-shape-1 {
            height: 220px;
            width: 220px;
            top: -60px;
            left: -100px;
            background: radial-gradient(#ffffff, #555555);
            opacity: 0.25;
            overflow: hidden;
            pointer-events: none;
        }

        #radius-shape-2 {
            border-radius: 38% 62% 63% 37% / 70% 33% 67% 30%;
            bottom: -60px;
            right: -90px;
            width: 280px;
            height: 280px;
            background: radial-gradient(#cccccc, #222222);
            opacity: 0.35;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-glass {
            background-color: hsla(0, 0%, 100%, 0.92) !important;
            backdrop-filter: saturate(180%) blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 1rem;
        }
    </style>
</head>
<body style="background-color: #111111;">

    <!-- Video Background -->
    <div class="video-bg-wrapper">
        <video autoplay muted loop playsinline>
            <source src="{{ asset('asset_depan/assets/img/videobanner.mp4') }}" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <!-- Section: Design Block -->
    <section class="min-vh-100 d-flex align-items-center overflow-hidden">
      <div class="container px-4 py-5 px-md-5 text-center text-lg-start">
        <div class="row gx-lg-5 align-items-center">
          
          <!-- Sisi Kiri: Teks Pengantar -->
          <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
            <a href="{{ url('/') }}" class="text-decoration-none">
              <h1 class="mb-4 display-5 fw-bold" style="color: #ffffff; letter-spacing: -0.5px;">
                Memo's Study Partner <br />
                <span style="color: #a3a3a3; font-size: 2rem;">Metode Mengajar Terbalik</span>
              </h1>
            </a>
            <p class="mb-0 fs-5" style="color: #d4d4d4; line-height: 1.6;">
              Mulai perjalanan belajarmu sekarang. Jelaskan kembali materi Sejarah SMA Kelas 11 kepada Memo dan tingkatkan level pemahamanmu.
            </p>
          </div>

          <!-- Sisi Kanan: Kartu Form Register -->
          <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
            <div id="radius-shape-1" class="position-absolute rounded-circle shadow"></div>
            <div id="radius-shape-2" class="position-absolute shadow"></div>

            <div class="card bg-glass shadow-lg">
              <div class="card-body px-4 py-4 py-md-5 px-md-5 text-start">
                <h3 class="fw-bold mb-1 text-dark">Buat Akun Baru</h3>
                <p class="text-muted mb-4">Daftar untuk mulai mengajar Memo</p>

                <form method="POST" action="{{ route('register') }}">
                  @csrf

                  <!-- Input Nama Lengkap -->
                  <div class="mb-3">
                    <label class="form-label fw-semibold text-dark" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                      class="form-control @error('name') is-invalid @enderror"
                      placeholder="Masukkan nama lengkap" required autocomplete="name" autofocus />
                    @error('name')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <!-- Input Email -->
                  <div class="mb-3">
                    <label class="form-label fw-semibold text-dark" for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                      class="form-control @error('email') is-invalid @enderror"
                      placeholder="nama@email.com" required autocomplete="email" />
                    @error('email')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <!-- Input Password -->
                  <div class="mb-3">
                    <label class="form-label fw-semibold text-dark" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password"
                      class="form-control @error('password') is-invalid @enderror"
                      placeholder="Minimal 8 karakter" required autocomplete="new-password" />
                    @error('password')
                      <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                      </span>
                    @enderror
                  </div>

                  <!-- Konfirmasi Password -->
                  <div class="mb-4">
                    <label class="form-label fw-semibold text-dark" for="password-confirm">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password-confirm" name="password_confirmation"
                      class="form-control"
                      placeholder="Ulangi kata sandi" required autocomplete="new-password" />
                  </div>

                  <!-- Tombol Submit -->
                  <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-dark btn-lg">
                      Daftar
                    </button>
                  </div>

                  <!-- Link ke Login -->
                  @if (Route::has('login'))
                    <div class="text-center">
                      <p class="mb-0 text-muted">Sudah punya akun?
                        <a href="{{ route('login') }}" class="fw-bold text-dark text-decoration-none">Masuk di sini</a>
                      </p>
                    </div>
                  @endif

                </form>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- Section: Design Block -->
</body>
</html>