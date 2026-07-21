<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Sistem Informasi Manajemen Alumni')</title>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CDN CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/style.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #B71C1C 0%, #8B1515 100%);
            --secondary-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --bg-gradient: radial-gradient(circle at 10% 20%, rgb(242, 246, 253) 0%, rgb(224, 233, 248) 90.1%);
            --dark-color: #1e1b4b;
            --light-color: #f8fafc;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.4);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #334155;
        }

        /* Premium Navbar styling */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            border-bottom: 1px solid var(--glass-border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }

        .navbar-brand-custom {
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        /* Card and Glassmorphism design */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.12);
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(183, 28, 28, 0.25);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(183, 28, 28, 0.35);
            color: white;
        }

        .btn-primary-custom:active {
            transform: translateY(0);
        }

        .btn-secondary-custom {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-secondary-custom:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Custom form design */
        .form-control-custom {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            background: #ffffff;
        }

        /* Footer styling */
        footer {
            margin-top: auto;
            background: rgba(255, 255, 255, 0.4);
            border-top: 1px solid var(--glass-border);
            backdrop-filter: blur(5px);
        }

        /* Hover animations */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-3px);
        }
            /* Auto-hide Scrollbar for all elements */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: transparent !important;
        }
        ::-webkit-scrollbar-thumb {
            background-color: rgba(183, 28, 28, 0) !important;
            border-radius: 10px;
        }
        body.is-scrolling ::-webkit-scrollbar-thumb,
        ::-webkit-scrollbar-thumb:hover {
            background-color: rgba(183, 28, 28, 0.5) !important;
        }
        body.is-scrolling ::-webkit-scrollbar-thumb:active,
        ::-webkit-scrollbar-thumb:active {
            background-color: rgba(183, 28, 28, 0.8) !important;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand navbar-brand-custom fs-4" href="{{ url('/') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>SIM ALUMNI
            </a>
            <button class="navbar-expand-lg navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ Request::is('alumni*') ? 'text-primary' : 'text-secondary' }}" href="{{ route('alumni.index') }}">
                                <i class="bi bi-people me-1"></i> Data Alumni
                            </a>
                        </li>
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <li class="nav-item me-3 text-secondary d-none d-lg-inline">
                            <span class="fw-medium text-dark"><i class="bi bi-person-circle me-1"></i> {{ Auth::user()->nama }}</span>
                            <span class="badge bg-indigo-subtle text-indigo border border-indigo-subtle rounded-pill px-2 py-1 small" style="background-color: #e0e7ff; color: #4338ca;">{{ ucfirst(Auth::user()->role) }}</span>
                        </li>
                        <li class="nav-item">
                            <!-- Hidden form used for fetching the CSRF token -->
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            <button type="button" onclick="openLogoutModal()" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold hover-lift">
                                <i class="bi bi-box-arrow-right me-1"></i> Keluar
                            </button>
                        </li>
                    @else
                        @if(!Request::is('login'))
                            <li class="nav-item">
                                <a class="btn btn-primary-custom btn-sm rounded-pill px-4" href="{{ route('login') }}">
                                    Masuk <i class="bi bi-arrow-right-short ms-1"></i>
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center">
        <div class="container text-muted small">
            <p class="mb-0">&copy; {{ date('Y') }} Sistem Informasi Manajemen Alumni. Dibuat dengan <i class="bi bi-heart-fill text-danger mx-1"></i> & Bootstrap 5.</p>
        </div>
    </footer>

    <!-- Bootstrap 5.3 CDN Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Initialize Popovers globally -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl)
            })
        });
    </script>
    @yield('scripts')
    <!-- Logout Modal Component -->
    <x-logout-modal />
    <script>
        // Global Auto-hide scrollbar logic
        let globalScrollTimeout;
        document.addEventListener('scroll', function ( event ) {
            clearTimeout(globalScrollTimeout);
            document.body.classList.add('is-scrolling');
            globalScrollTimeout = setTimeout(function() {
                document.body.classList.remove('is-scrolling');
            }, 800);
        }, true); // use capture phase to detect scroll on any internal div
    </script>
</body>
</html>
