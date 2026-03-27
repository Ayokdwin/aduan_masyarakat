<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="icon" type="image/x-icon" href="img/l__1_-removebg-preview.ico">
    <title>Daftar Aduan</title>

    <link href="{{ asset('Selecao') }}/assets/img/favicon.png" rel="icon">
    <link href="{{ asset('Selecao') }}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="{{ asset('Selecao') }}/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/style.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-shared.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-list.css" rel="stylesheet">
</head>

<body class="frontend-clean frontend-list">
    @php
        $totalAduan = $pengaduan->count();
        $totalProses = $pengaduan->where('status', 'proses')->count();
        $totalSelesai = $pengaduan->where('status', 'selesai')->count();
    @endphp

    <section class="aduan-page">
        <div class="container aduan-shell">
            <div class="hero-panel" data-aos="fade-up">
                <h1>Daftar Aduan Masyarakat</h1>
                <p>
                    Pantau laporan yang masuk dengan tampilan yang lebih jelas, cepat dipindai, dan mudah
                    disaring berdasarkan status maupun kata kunci.
                </p>
                <div class="hero-badges">
                    <span class="hero-badge"><i class="bi bi-lightning-charge-fill me-1"></i> Responsif di mobile</span>
                    <span class="hero-badge"><i class="bi bi-funnel-fill me-1"></i> Filter instan</span>
                    <span class="hero-badge"><i class="bi bi-journal-text me-1"></i> Ringkasan status</span>
                </div>
            </div>

            <div class="row g-4 mt-1">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
                    <div class="stat-card">
                        <div class="icon-wrap icon-total">
                            <i class="bi bi-collection"></i>
                        </div>
                        <span class="stat-value" id="total-count">{{ $totalAduan }}</span>
                        <p class="stat-label">Total aduan tersedia</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-card">
                        <div class="icon-wrap icon-process">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <span class="stat-value">{{ $totalProses }}</span>
                        <p class="stat-label">Masih dalam proses</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="stat-card">
                        <div class="icon-wrap icon-done">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <span class="stat-value">{{ $totalSelesai }}</span>
                        <p class="stat-label">Sudah selesai ditangani</p>
                    </div>
                </div>
            </div>

            <div class="filter-panel" data-aos="fade-up" data-aos-delay="200">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label class="filter-label" for="searchAduan">Cari Aduan</label>
                        <input type="text" id="searchAduan" class="form-control"
                            placeholder="Cari nama, lokasi, atau isi laporan">
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="filter-label" for="filterStatus">Filter Status</label>
                        <select id="filterStatus" class="form-select">
                            <option value="all">Semua status</option>
                            <option value="proses">Proses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6 text-md-end">
                        <div class="results-text pt-md-4" id="resultsText">
                            Menampilkan {{ $totalAduan }} aduan
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-1" id="aduanList">
                @forelse ($pengaduan as $key)
                    <div class="col-md-6 col-xl-4 aduan-item" data-status="{{ $key->status }}"
                        data-search="{{ strtolower($key->nama . ' ' . $key->alamat . ' ' . $key->isi_laporan) }}"
                        data-aos="zoom-in-up">
                        <a href="/card/{{ $key->id_pengaduan }}" class="aduan-link">
                            <article class="aduan-card">
                                <div class="aduan-meta">
                                    <p class="aduan-date mb-0">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ date('d M Y', strtotime($key->tgl_pengaduan)) }}
                                    </p>
                                    <span class="status-pill {{ $key->status }}">
                                        <i class="bi bi-{{ $key->status == 'proses' ? 'hourglass-split' : 'check2-circle' }}"></i>
                                        {{ $key->status }}
                                    </span>
                                </div>

                                <h3 class="aduan-name">{{ $key->nama }}</h3>

                                <div class="aduan-location">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <span>{{ $key->alamat }}</span>
                                </div>

                                <p class="aduan-text">{{ \Illuminate\Support\Str::limit($key->isi_laporan, 120) }}</p>

                                <div class="aduan-footer">
                                    <span>ID Aduan #{{ $key->id_pengaduan }}</span>
                                    <span class="read-more">Lihat detail <i class="bi bi-arrow-right-short"></i></span>
                                </div>
                            </article>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-card">
                            <i class="bi bi-inbox"></i>
                            <h4>Belum ada aduan</h4>
                            <p class="mb-0 text-muted">Data aduan akan muncul di halaman ini setelah laporan dikirim.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-5">
                <a href="/" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali ke beranda</span>
                </a>
            </div>
        </div>
    </section>

    <script src="{{ asset('Selecao') }}/assets/vendor/aos/aos.js"></script>
    <script src="{{ asset('Selecao') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('Selecao') }}/assets/js/main.js"></script>
    <script>
        AOS.init();

        @if ($message = Session::get('success'))
            Swal.fire({
                icon: 'success',
                title: 'App said :',
                text: '{{ $message }}'
            })
        @endif

        const searchInput = document.getElementById('searchAduan');
        const statusFilter = document.getElementById('filterStatus');
        const resultsText = document.getElementById('resultsText');
        const items = Array.from(document.querySelectorAll('.aduan-item'));

        function filterAduan() {
            const searchValue = searchInput.value.trim().toLowerCase();
            const statusValue = statusFilter.value;
            let visibleCount = 0;

            items.forEach((item) => {
                const status = item.dataset.status;
                const search = item.dataset.search;
                const matchesSearch = !searchValue || search.includes(searchValue);
                const matchesStatus = statusValue === 'all' || status === statusValue;
                const isVisible = matchesSearch && matchesStatus;

                item.style.display = isVisible ? '' : 'none';

                if (isVisible) {
                    visibleCount += 1;
                }
            });

            resultsText.textContent = `Menampilkan ${visibleCount} aduan`;

        }

        searchInput.addEventListener('input', filterAduan);
        statusFilter.addEventListener('change', filterAduan);
    </script>
</body>

</html>
