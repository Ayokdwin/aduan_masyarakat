<aside class="admin-sidebar p-3 p-lg-4">
    <div class="d-flex flex-column h-100">
        <div class="mb-4">
            <a href="/admin" class="brand d-flex align-items-center gap-3">
                <div class="bg-white text-primary rounded-4 d-inline-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                    <i class="bi bi-grid-1x2-fill fs-4"></i>
                </div>
                <div>
                    <div class="fw-semibold">Admin Pengaduan</div>
                    <small class="text-white-50">Bootstrap panel</small>
                </div>
            </a>
        </div>

        <div class="rounded-4 p-3 mb-4" style="background: rgba(255,255,255,0.08);">
            <div class="fw-semibold">{{ auth()->user()->name }}</div>
            <div class="text-white-50 small">{{ auth()->user()->email }}</div>
        </div>

        <nav class="nav flex-column gap-2">
            <a href="/admin" class="nav-link {{ $sidebar == 'dashboard' ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="/admin/aduan_masuk" class="nav-link {{ $sidebar == 'aduan' ? 'active' : '' }}">
                <i class="bi bi-chat-left-text"></i>
                <span>Aduan Masuk</span>
            </a>
            @if (auth()->user()->level == 'administrator')
                <a href="/admin/masyarakat" class="nav-link {{ $sidebar == 'masyarakat' ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Masyarakat</span>
                </a>
                <a href="/admin/petugas" class="nav-link {{ $sidebar == 'petugas' ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span>Petugas</span>
                </a>
            @endif
        </nav>

        <div class="mt-auto pt-4">
            <form id="logout-form" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 rounded-4">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>
</aside>
