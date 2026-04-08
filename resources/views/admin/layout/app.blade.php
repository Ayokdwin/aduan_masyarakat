<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/l__1_-removebg-preview.ico') }}">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --admin-bg: #f4f7fb;
            --admin-surface: #ffffff;
            --admin-border: #dbe3ef;
            --admin-text: #183153;
            --admin-muted: #6b7a90;
            --admin-accent: #0d6efd;
            --admin-accent-soft: #e8f1ff;
            --admin-success-soft: #e9f7ef;
            --admin-warning-soft: #fff4dd;
        }

        body {
            background: linear-gradient(180deg, #eef4fb 0%, #f8fafc 100%);
            color: var(--admin-text);
        }

        .admin-shell {
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 280px;
            background: #10233f;
            color: #dbe8ff;
        }

        .admin-sidebar .brand {
            color: #fff;
            text-decoration: none;
        }

        .admin-sidebar .nav-link {
            color: #c7d7f4;
            border-radius: 0.9rem;
            padding: 0.8rem 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }

        .admin-main {
            min-width: 0;
            flex: 1;
        }

        .admin-topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--admin-border);
        }

        .page-card,
        .stat-card {
            background: var(--admin-surface);
            border: 1px solid var(--admin-border);
            border-radius: 1.25rem;
            box-shadow: 0 14px 35px rgba(15, 35, 63, 0.06);
        }

        .stat-card {
            padding: 1.25rem;
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .table thead th {
            white-space: nowrap;
            color: var(--admin-muted);
            font-size: 0.84rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .badge-soft-primary {
            background: var(--admin-accent-soft);
            color: var(--admin-accent);
        }

        .badge-soft-success {
            background: var(--admin-success-soft);
            color: #1b7f46;
        }

        .badge-soft-warning {
            background: var(--admin-warning-soft);
            color: #a56b00;
        }

        .section-title {
            font-size: 1.65rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .section-subtitle {
            color: var(--admin-muted);
            margin-bottom: 0;
        }

        .admin-footer {
            color: var(--admin-muted);
            font-size: 0.95rem;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 100%;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="admin-shell d-lg-flex">
        @include('admin.layout.sidebar')

        <div class="admin-main d-flex flex-column">
            @include('admin.layout.navbar')

            <main class="flex-grow-1 p-3 p-lg-4">
                @yield('content')
            </main>

            <footer class="admin-footer px-3 px-lg-4 pb-4">
                <div class="page-card p-3 text-center">
                    Panel admin Bootstrap sederhana untuk maintenance yang lebih mudah.
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('Selecao') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if ($message = Session::get('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ $message }}'
            });
        @endif
        @if ($message = Session::get('update'))
            Swal.fire({
                icon: 'warning',
                title: 'Perubahan',
                text: '{{ $message }}'
            });
        @endif
        @if ($message = Session::get('delete') ?: Session::get('danger'))
            Swal.fire({
                icon: 'error',
                title: 'Informasi',
                text: '{{ $message }}'
            });
        @endif
    </script>
    @stack('scripts')
</body>

</html>
