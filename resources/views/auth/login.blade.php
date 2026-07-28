<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk - Sistem Informasi Manajemen Alumni</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CDN CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --gradient-start: #B71C1C;
            --gradient-end: #091E99;
            --bg-input: #F7FAFC;
        }

        html { height: 100%; overflow: hidden; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            height: 100vh;
            overflow: hidden;
            margin: 0;
            padding: 0;
            display: flex;
        }

        /* Split Layout Container */
        .split-container {
            display: flex;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }

        /* Left Column - Login (60%) */
        .login-side {
            flex: 0 0 60%;
            width: 60%;
            height: 100vh;
            overflow: hidden;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 2rem;
            padding: 3rem 5rem;
            position: relative;
        }

        /* Right Column - Branding (40%) */
        .branding-side {
            flex: 0 0 40%;
            width: 40%;
            height: 100vh;
            margin: 0;
            border-radius: 0;
            border-top-left-radius: 40px;
            background: linear-gradient(135deg, #091e99, #b71c1c);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem 1.5rem 0 4rem;
            position: relative;
            overflow: visible;
        }

        /* Form Wrapper to center vertically */
        .login-form-wrapper {
            max-width: 460px;
            width: 100%;
            margin: 0;
            flex-shrink: 0;
        }

        /* Headings */
        .welcome-title {
            font-size: 3.25rem;
            font-weight: 800;
            color: #000000;
            margin-bottom: 0.5rem;
            letter-spacing: -1.5px;
        }

        .welcome-subtitle {
            font-size: 1rem;
            color: #718096;
            font-weight: 600;
            margin-bottom: 3.5rem;
        }

        /* Form styling */
        .input-group-custom {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control-custom {
            background-color: #f8fafc !important;
            border: 1.5px solid transparent !important;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.15) !important;
            border-radius: 12px !important;
            padding: 14px 20px !important;
            font-size: 1rem !important;
            color: #2D3748 !important;
            width: 100%;
            transition: border-color 0.2s ease, background-color 0.2s ease !important;
        }

        .form-control-custom:focus {
            background-color: #ffffff !important;
            outline: none !important;
            border: 1.5px solid #091e99 !important;
            box-shadow: 0 4px 12px rgba(9, 30, 153, 0.15) !important;
        }

        /* Error States */
        .form-control-custom.is-invalid {
            border-color: #E53E3E !important;
        }

        /* Buttons */
        .btn-submit-gradient {
            width: 100%;
            background: linear-gradient(135deg, var(--gradient-end) 0%, var(--gradient-start) 100%) !important;
            border: none !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 1.1rem !important;
            padding: 1rem !important;
            border-radius: 14px !important;
            box-shadow: 0 12px 25px rgba(26, 41, 128, 0.25) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
            cursor: pointer;
            margin-top: 1rem;
        }

        .btn-submit-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(26, 41, 128, 0.35) !important;
            opacity: 0.95;
        }

        .btn-submit-gradient:active {
            transform: translateY(0);
        }

        /* Links */
        .link-lihat-nisn {
            color: #000000 !important;
            font-weight: 700;
            text-decoration: underline !important;
            font-size: 0.9rem;
            transition: opacity 0.2s ease;
        }

        .link-lihat-nisn:hover {
            opacity: 0.7;
        }

        /* Bottom Row left side */
        .left-bottom-row {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            width: 100%;
            margin-top: 0;
            flex-shrink: 0;
        }

        /* Panduan Login Trigger */
        .btn-panduan-trigger {
            background: none;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            color: #000000;
            font-size: 0.95rem;
            cursor: pointer;
            padding: 0.5rem;
            transition: opacity 0.2s ease;
            outline: none;
        }

        .btn-panduan-trigger:hover, .btn-panduan-trigger:focus {
            opacity: 0.7;
            text-decoration: underline;
        }

        .circle-question {
            width: 22px;
            height: 22px;
            background-color: #000000;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 800;
        }

        /* Branding Side Content */
        .branding-header {
            display: flex;
            justify-content: flex-end;
            width: 100%;
        }

        .school-logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .school-logo {
            width: 48px;
            height: 48px;
        }

        .school-name {
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .branding-body {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            height: 100%;
            padding-top: 2rem;
            z-index: 10;
        }

        .brand-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 1.25rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
        }

        /* Illustration Positioning */
        .illustration-wrapper {
            position: absolute;
            bottom: 0;
            left: -20%;
            width: 120%;
            overflow: visible;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
        }

        .floating-illustration {
            width: 90%;
            max-width: 600px;
            height: auto;
            transition: opacity 0.3s ease;
            object-fit: contain;
            transform: none;
            margin: 0;
        }

        /* Glassmorphic Popover */
        .guide-popover {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            width: calc(100% - 4rem);
            height: 70%;
            background: rgba(245, 247, 250, 0.85);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border-radius: 20px; /* rounded corners: radius 5 (looks like 20px visually in designs) */
            padding: 2.25rem 2rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.18);
            z-index: 1050;
            color: #1A202C;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
        }

        .guide-popover.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .guide-popover::-webkit-scrollbar {
            width: 6px;
        }
        .guide-popover::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.03);
            border-radius: 10px;
        }
        .guide-popover::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 10px;
        }

        .popover-close-btn {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            background: none;
            border: none;
            font-size: 1.35rem;
            color: #4A5568;
            cursor: pointer;
            transition: color 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem;
            border-radius: 50%;
        }

        .popover-close-btn:hover {
            color: #000000;
            background-color: rgba(0,0,0,0.05);
        }

        .guide-section-title {
            font-weight: 800;
            font-size: 0.95rem;
            margin-top: 1.25rem;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #2D3748;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            padding-bottom: 0.25rem;
        }

        .guide-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }

        .guide-list-item {
            position: relative;
            padding-left: 1.25rem;
            margin-bottom: 0.65rem;
            font-size: 0.85rem;
            line-height: 1.5;
            color: #4A5568;
        }

        .guide-list-item strong {
            color: #1A202C;
        }

        .guide-list-item::before {
            content: "•";
            position: absolute;
            left: 0.25rem;
            top: 0;
            color: var(--gradient-start);
            font-weight: 900;
            font-size: 1.1rem;
            line-height: 1;
        }

        .guide-text-desc {
            font-size: 0.85rem;
            line-height: 1.5;
            color: #4A5568;
            margin-bottom: 0.75rem;
        }

        .guide-link {
            color: var(--gradient-start);
            font-weight: 700;
            text-decoration: underline;
        }

        .guide-link:hover {
            color: var(--gradient-end);
        }

        /* Responsive Layout adjustments */
        @media (max-width: 1024px) {
            .login-side {
                padding: 3rem 3rem 2rem 3rem;
            }
            .branding-side {
                padding: 3rem 2.5rem;
            }
            .welcome-title {
                font-size: 2.75rem;
            }
            .floating-illustration {
                width: 135%;
                transform: translateX(-12%);
                margin-bottom: -10%;
            }
        }

        @media (max-width: 991px) {
            html { overflow: hidden auto; }
            body {
                overflow-y: auto;
                height: auto;
            }
            .split-container {
                flex-direction: column;
                height: auto;
                min-height: 100vh;
            }
            .login-side {
                flex: 0 0 100%;
                width: 100%;
                height: auto;
                min-height: 100vh;
                overflow-y: auto;
                padding: 3rem 2rem;
            }
            .branding-side {
                display: block; 
                position: static;
                width: 0;
                height: 0;
                flex: none;
                overflow: visible;
                padding: 0;
            }
            .branding-header, .branding-body {
                display: none; /* Hide branding elements but keep container alive for popover */
            }

            .guide-popover {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                height: auto;
                max-height: 80vh;
                border-radius: 20px 20px 0 0;
                padding: 1.75rem 1.5rem;
                z-index: 2000;
                overflow-y: auto;
                border: 1px solid rgba(0, 0, 0, 0.08);
                box-shadow: 0 -8px 30px rgba(0, 0, 0, 0.15);
            }

            .guide-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.45);
                z-index: 1999;
            }
            .guide-overlay.show {
                display: block;
            }

            input:-webkit-outofill,
            input:-webkit-outofill:hover,
            input:-webkit-outofill:focus,
            input:-webkit-outofill:active {
                -webkit-box-shadow: 0 0 0 30px #2D3748 inset !important;
                -webkit-text-fill-color: #000000 !important;
                transition: background-color 5000s ease-in-out 0s;
            }
        }
    </style>
</head>
<body>

    <div class="split-container">
        
        <!-- Left Side: Login Form -->
        <main class="login-side" aria-label="Area Login">
            
            <div class="login-form-wrapper">
                
                <!-- Welcome Title -->
                <h1 class="welcome-title">Selamat Datang</h1>
                <p class="welcome-subtitle">Login untuk mengakses info selengkapnya</p>
                
                <!-- Validation Alerts -->
                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-4 p-3 mb-4 shadow-sm" role="alert" style="background-color: #FFF5F5; color: #C53030;">
                        <ul class="mb-0 ps-3 small fw-semibold">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                
                @if (session('error'))
                    <div class="alert alert-danger border-0 rounded-4 p-3 mb-4 shadow-sm" role="alert" style="background-color: #FFF5F5; color: #C53030;">
                        <p class="mb-0 small fw-semibold"><i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}</p>
                    </div>
                @endif
@if (session('success'))
                    <div class="alert alert-success border-0 rounded-4 p-3 mb-4 shadow-sm" role="alert" style="background-color: #F0FFF4; color: #22543D;">
                        <p class="mb-0 small fw-semibold"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Username / NISN Field -->
                    <div class="mb-3">
                        <div class="input-group-custom">
                            <input type="text" 
                                   class="form-control-custom @error('username') is-invalid @enderror" 
                                   id="username" 
                                   name="username" 
                                   placeholder="Masukkan Username" 
                                   value="{{ old('username') }}" 
                                   required 
                                   autocomplete="username" 
                                   autofocus>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="mb-2">
                        <div class="input-group-custom">
                            <input type="password" 
                                   class="form-control-custom @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Masukkan Password" 
                                   required 
                                   autocomplete="current-password">
                        </div>
                    </div>

                    <!-- Lihat NISN Link -->
                    <div class="mb-4">
                        <a href="https://nisn.data.kemendikdasmen.go.id/" target="_blank" class="link-lihat-nisn" aria-label="Lihat NISN di situs resmi Kemendikbud (Membuka tab baru)">Lihat NISN</a>
                    </div>

                    <!-- Remember Me Option (Hidden or Small) -->
                    <div class="form-check mb-4 d-none">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                        <label class="form-check-label text-muted" for="remember">Ingat Saya</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit-gradient">Login</button>
                </form>

            </div>

            <!-- Bottom Row: Help Link -->
            <div class="left-bottom-row">
                <button type="button" 
                        class="btn-panduan-trigger" 
                        id="btn-panduan" 
                        aria-haspopup="dialog" 
                        aria-expanded="false" 
                        aria-controls="guide-popover">
                    <span class="circle-question">?</span>
                    <span>Panduan Login</span>
                </button>
            </div>

        </main>

        <!-- Right Side: Branding -->
        <section class="branding-side" aria-label="Branding SIM Alumni">
            
            <!-- School Logo -->
            <div class="branding-header">
                <div class="school-logo-container">
                    <img src="{{ asset('images/Logo UA Revisi.png') }}" class="school-logo" alt="Logo Ummul Akhyar">
                    <span class="school-name">UMMUL AKHYAR</span>
                </div>
            </div>

            <!-- Brand Texts -->
            <div class="branding-body">
                <h2 class="brand-title">Akses Data Alumni</h2>
                <p class="brand-subtitle">Secara Cepat dan Aman</p>
                
                <!-- Floating Illustration -->
                <div class="illustration-wrapper">
                    <img src="{{ asset('images/Elemen Login.png') }}" class="floating-illustration" alt="Ilustrasi Data Alumni">
                </div>
            </div>
            
            <!-- Custom Glassmorphic Popover inside Right Side -->
            <div class="guide-overlay" id="guideOverlay"></div>
            <div class="guide-popover" 
                 id="guide-popover" 
                 role="dialog" 
                 aria-modal="false" 
                 aria-label="Panduan Login" 
                 tabindex="-1">
                
                

                <!-- Section: Tipe Login -->
                <div class="guide-section-title" style="margin-top: 0;">Panduan Pengguna</div>
                <ul class="guide-list">
                    <li class="guide-list-item">
                        <strong>Alumni :</strong> Login menggunakan NISN sebagai Username dan enam digit terakhir NISN sebagai Password. Anda dapat menekan tautan ‘Lihat NISN’ untuk melihat nomor NISN anda yang terdaftar di situs resmi KEMENDIKBUD.
                    </li>
                    <li class="guide-list-item">
                        <strong>Administrator :</strong> Login menggunakan Username unik dan enam digit terakhir Username tersebut sebagai Password.
                    </li>
                </ul>

                <!-- Section: Cara Mencari NISN -->
                <div class="guide-section-title">Cara mencari NISN di situs resmi KEMENDIKBUD</div>
                <p class="guide-text-desc">
                    Setelah menekan tautan ‘Lihat NISN’, anda akan diarahkan pada sebuah halaman web <a href="https://nisn.data.kemendikdasmen.go.id/" target="_blank" class="guide-link">https://nisn.data.kemendikdasmen.go.id/</a>. Beberapa hal yang perlu anda lakukan adalah :
                </p>
                <ul class="guide-list">
                    <li class="guide-list-item">Pada Tipe Pencarian, pilih opsi pencarian Berdasarkan Nama</li>
                    <li class="guide-list-item">Selanjutnya isi data diri berupa Nama Lengkap, Tempat Lahir, Tanggal Lahir, dan Nama Ibu Kandung</li>
                    <li class="guide-list-item">Pastikan semua kolom telah terisi dengan benar, kemudian tekan tombol Cari Data Siswa</li>
                </ul>

            </div>
          </section>

    </div>

    <!-- Bootstrap 5.3 CDN Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Custom Popover Functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnPanduan = document.getElementById('btn-panduan');
            const guidePopover = document.getElementById('guide-popover');
            const guideOverlay = document.getElementById('guideOverlay');

            // Prevent display:none issue on mobile by moving elements to body if needed, 
            // but keeping DOM structure correct for desktop styling.
            // (We leave it alone to follow user instruction strictly)

            function openPopover() {
                guidePopover.classList.add('show');
                if(guideOverlay) guideOverlay.classList.add('show');
                btnPanduan.setAttribute('aria-expanded', 'true');
                guidePopover.focus();
                
                if (window.innerWidth >= 992) {
                    const illustrasiEl = document.querySelector('.floating-illustration');
                    if (illustrasiEl) {
                        illustrasiEl.style.opacity = '0';
                        illustrasiEl.style.pointerEvents = 'none';
                    }
                }
            }

            function closePopover() {
                guidePopover.classList.remove('show');
                if(guideOverlay) guideOverlay.classList.remove('show');
                btnPanduan.setAttribute('aria-expanded', 'false');
                btnPanduan.focus();
                
                if (window.innerWidth >= 992) {
                    const illustrasiEl = document.querySelector('.floating-illustration');
                    if (illustrasiEl) {
                        illustrasiEl.style.opacity = '1';
                        illustrasiEl.style.pointerEvents = 'auto';
                    }
                }
            }

            if(guideOverlay) {
                guideOverlay.addEventListener('click', function() {
                    closePopover();
                });
            }

            // Click listener for Toggle
            btnPanduan.addEventListener('click', function (e) {
                e.stopPropagation();
                if (guidePopover.classList.contains('show')) {
                    closePopover();
                } else {
                    openPopover();
                }
            });

            

            // Close when clicking outside of the popover
            document.addEventListener('click', function (e) {
                if (guidePopover.classList.contains('show') && 
                    !guidePopover.contains(e.target) && 
                    e.target !== btnPanduan && 
                    !btnPanduan.contains(e.target)) {
                    closePopover();
                }
            });

            // Close popover when ESC key is pressed
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && guidePopover.classList.contains('show')) {
                    closePopover();
                }
            });
        });
    </script>

</body>
</html>
