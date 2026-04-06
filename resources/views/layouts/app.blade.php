
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
  <link rel="stylesheet" href="{{ asset('adminlte') }}/dist/css/adminlte.min.css">
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/animate.css/animate.min.css" rel="stylesheet"> --}}
  <link href="{{ asset('Selecao') }}/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css"
      rel="stylesheet">
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css"
      rel="stylesheet"> --}}
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet"> --}}
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/glightbox/css/glightbox.min.css"
      rel="stylesheet"> --}}
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/remixicon/remixicon.css" rel="stylesheet"> --}}
  {{-- <link href="{{ asset('Selecao') }}/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet"> --}}

  <!-- Template Main CSS File -->
  {{-- <link href="{{ asset('Selecao') }}/assets/css/style.css" rel="stylesheet"> --}}
  <style>
    :root {
        --auth-bg: #0f172a;
        --auth-bg-soft: #1e293b;
        --auth-card: rgba(255, 255, 255, 0.92);
        --auth-card-dark: rgba(15, 23, 42, 0.78);
        --auth-primary: #0f766e;
        --auth-primary-dark: #115e59;
        --auth-accent: #f59e0b;
        --auth-text: #0f172a;
        --auth-muted: #64748b;
        --auth-border: rgba(148, 163, 184, 0.24);
        --auth-shadow: 0 28px 80px rgba(15, 23, 42, 0.28);
    }

    body.auth-page {
        min-height: 100vh;
        background:
            radial-gradient(circle at top left, rgba(20, 184, 166, 0.22), transparent 34%),
            radial-gradient(circle at bottom right, rgba(245, 158, 11, 0.16), transparent 30%),
            linear-gradient(135deg, #0f172a 0%, #111827 45%, #1e293b 100%);
        color: var(--auth-text);
        font-family: 'Nunito', sans-serif;
    }

    .auth-nav {
        background: rgba(15, 23, 42, 0.72) !important;
        backdrop-filter: blur(18px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .auth-brand {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .auth-brand-mark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.9rem;
        background: linear-gradient(135deg, var(--auth-primary), var(--auth-accent));
        color: #fff;
        font-weight: 800;
        letter-spacing: 0.08em;
        box-shadow: 0 12px 30px rgba(15, 118, 110, 0.35);
    }

    .auth-brand-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: 0.02em;
    }

    .auth-brand-subtitle {
        margin: 0;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.7);
    }

    .auth-nav .nav-link {
        color: rgba(255, 255, 255, 0.78) !important;
        font-weight: 700;
    }

    .auth-nav .nav-link:hover,
    .auth-nav .nav-link:focus,
    .auth-nav .nav-link.active {
        color: #fff !important;
    }

    .auth-shell {
        width: min(1120px, calc(100% - 2rem));
        margin: 2rem auto;
    }

    .auth-card {
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 28px;
        box-shadow: var(--auth-shadow);
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(20px);
    }

    .auth-panel {
        padding: 3.25rem;
        height: 100%;
    }

    .auth-panel-brand {
        background:
            linear-gradient(180deg, rgba(15, 23, 42, 0.24), rgba(15, 23, 42, 0.58)),
            linear-gradient(140deg, rgba(15, 118, 110, 0.92), rgba(15, 23, 42, 0.96));
        color: #fff;
        position: relative;
        isolation: isolate;
    }

    .auth-panel-brand::before,
    .auth-panel-brand::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        z-index: -1;
    }

    .auth-panel-brand::before {
        width: 16rem;
        height: 16rem;
        top: -5rem;
        right: -4rem;
    }

    .auth-panel-brand::after {
        width: 12rem;
        height: 12rem;
        bottom: -4rem;
        left: -3rem;
    }

    .auth-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .auth-panel-brand h1 {
        margin-top: 1.5rem;
        font-size: clamp(2rem, 3vw, 3rem);
        font-weight: 800;
        line-height: 1.1;
    }

    .auth-panel-brand p {
        max-width: 28rem;
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
    }

    .auth-feature-list {
        display: grid;
        gap: 1rem;
        margin-top: 2rem;
    }

    .auth-feature {
        padding: 1rem 1.1rem;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .auth-feature strong {
        display: block;
        margin-bottom: 0.3rem;
        font-size: 0.98rem;
    }

    .auth-feature span {
        color: rgba(255, 255, 255, 0.72);
        font-size: 0.92rem;
    }

    .auth-panel-form {
        background: var(--auth-card);
    }

    .auth-form-header {
        margin-bottom: 2rem;
    }

    .auth-form-header h2 {
        margin-bottom: 0.5rem;
        font-size: 2rem;
        font-weight: 800;
        color: var(--auth-text);
    }

    .auth-form-header p {
        margin: 0;
        color: var(--auth-muted);
    }

    .auth-label {
        margin-bottom: 0.55rem;
        font-weight: 700;
        color: var(--auth-text);
    }

    .auth-input {
        height: 3.35rem;
        border-radius: 16px;
        border: 1px solid var(--auth-border);
        background: rgba(248, 250, 252, 0.95);
        padding: 0.95rem 1rem;
        color: var(--auth-text);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .auth-input:focus {
        border-color: rgba(15, 118, 110, 0.45);
        box-shadow: 0 0 0 0.25rem rgba(15, 118, 110, 0.12);
        transform: translateY(-1px);
    }

    .auth-input.is-invalid {
        border-color: #dc3545;
        background-image: none;
    }

    .auth-input-wrap {
        position: relative;
    }

    .auth-input-wrap .auth-input {
        padding-right: 4.75rem;
    }

    .auth-toggle-password {
        position: absolute;
        top: 50%;
        right: 0.75rem;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--auth-primary-dark);
        font-size: 0.86rem;
        font-weight: 800;
        padding: 0.35rem 0.5rem;
        border-radius: 10px;
    }

    .auth-toggle-password:hover,
    .auth-toggle-password:focus {
        background: rgba(15, 118, 110, 0.08);
        color: var(--auth-primary);
    }

    .auth-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 3.5rem;
        border: 0;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--auth-primary), var(--auth-primary-dark));
        color: #fff;
        font-weight: 800;
        letter-spacing: 0.02em;
        box-shadow: 0 16px 30px rgba(15, 118, 110, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .auth-submit:hover,
    .auth-submit:focus {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 20px 34px rgba(15, 118, 110, 0.3);
        filter: saturate(1.05);
    }

    .auth-link {
        color: var(--auth-primary-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .auth-link:hover,
    .auth-link:focus {
        color: var(--auth-primary);
        text-decoration: underline;
    }

    .auth-helper-text,
    .form-check-label {
        color: var(--auth-muted);
    }

    .auth-status {
        border: 1px solid rgba(15, 118, 110, 0.16);
        border-radius: 18px;
        background: rgba(15, 118, 110, 0.08);
        color: var(--auth-primary-dark);
        padding: 0.95rem 1rem;
        margin-bottom: 1.25rem;
        font-weight: 700;
    }

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 1.75rem 0 0;
        color: var(--auth-muted);
        font-size: 0.92rem;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: rgba(148, 163, 184, 0.24);
    }

    @media (max-width: 991.98px) {
        .auth-panel {
            padding: 2rem;
        }

        .auth-panel-brand {
            min-height: auto;
        }
    }

    @media (max-width: 575.98px) {
        .auth-shell {
            width: min(100% - 1rem, 100%);
            margin: 1rem auto;
        }

        .auth-panel {
            padding: 1.5rem;
        }

        .auth-form-header h2 {
            font-size: 1.65rem;
        }
    }
  </style>
</head>
<body class="auth-page">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm auth-nav">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-3" href="{{ url('/') }}">
                  <span class="auth-brand-mark">LK</span>
                  <span class="auth-brand">
                    <span class="auth-brand-title">Lapor Kang</span>
                    <span class="auth-brand-subtitle">Sistem pengaduan masyarakat</span>
                  </span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                    </ul>
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/auth.js') }}" defer></script>
</body>
</html>
