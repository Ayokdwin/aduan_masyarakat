<header class="admin-topbar sticky-top">
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 mb-1">@yield('title')</h1>
                <p class="section-subtitle">Kelola data pengaduan, pengguna, dan tindak lanjut dari satu panel .</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill badge-soft-primary px-3 py-2 text-uppercase">{{ auth()->user()->level }}</span>
                <span class="text-muted small d-none d-md-inline">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </div>
</header>
