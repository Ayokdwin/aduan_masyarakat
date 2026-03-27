<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="icon" type="image/x-icon" href="img/l__1_-removebg-preview.ico">
    <title>Lapor Kang!</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <link href="{{ asset('Selecao') }}/assets/img/favicon.png" rel="icon">
    <link href="{{ asset('Selecao') }}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="{{ asset('Selecao') }}/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/style.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-shared.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-home.css" rel="stylesheet">
</head>

<body class="frontend-clean frontend-home">
    @php
        $totalAduan = $aduan->count();
        $totalProses = $aduan->where('status', 'proses')->count();
        $totalSelesai = $aduan->where('status', 'selesai')->count();
    @endphp

    <header id="header" class="fixed-top d-flex align-items-center header-transparent">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="logo">
                <h1><a href="/">LAPOR KANG!</a></h1>
            </div>

            <nav id="navbar" class="navbar">
                <ul>
                    @guest
                        <li><a class="nav-link scrollto" href="/login">Login</a></li>
                        <li><a class="nav-link scrollto" href="/register">Sign up</a></li>
                    @else
                        <li><a class="nav-link scrollto" href="#lapor">Lapor</a></li>
                        <li><a class="nav-link scrollto" href="#aduan-terbaru">Aduan</a></li>
                        <li>
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero-modern">
        <div class="container hero-shell">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <div class="hero-copy" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="bi bi-megaphone-fill"></i>
                            Layanan Aspirasi dan Pengaduan
                        </span>

                        <h1 class="hero-title">Laporkan masalah publik dengan tampilan yang lebih jelas dan mudah dipantau.</h1>

                        <p class="hero-text">
                            Sampaikan laporan masyarakat langsung ke sistem, lengkapi bukti foto, dan pantau status
                            penanganannya dari tampilan yang lebih modern, ringkas, dan mudah dibaca.
                        </p>

                        <div class="hero-actions">
                            @auth
                                <a href="#lapor" class="hero-btn-primary">
                                    <i class="bi bi-send-fill"></i>
                                    <span>Buat Laporan</span>
                                </a>
                            @else
                                <a href="/login" class="hero-btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>Masuk untuk Melapor</span>
                                </a>
                            @endauth

                            <a href="/daftar_aduan" class="hero-btn-secondary">
                                <i class="bi bi-journal-richtext"></i>
                                <span>Lihat Semua Aduan</span>
                            </a>
                        </div>

                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="value">{{ $totalAduan }}</span>
                                <p class="label">Aduan terbaru ditampilkan</p>
                            </div>
                            <div class="hero-stat">
                                <span class="value">{{ $totalProses }}</span>
                                <p class="label">Status masih proses</p>
                            </div>
                            <div class="hero-stat">
                                <span class="value">{{ $totalSelesai }}</span>
                                <p class="label">Sudah selesai</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-panel" data-aos="fade-left">
                        <div class="mini-card">
                            <h3>Tulis laporan dengan jelas</h3>
                            <p>Masukkan nama, lokasi kejadian, deskripsi masalah, dan foto pendukung agar aduan lebih mudah diproses.</p>
                        </div>
                        <div class="mini-card">
                            <h3>Status mudah dipantau</h3>
                            <div class="bullet">
                                <i class="bi bi-hourglass-split"></i>
                                <span>`proses` untuk aduan yang sedang ditindaklanjuti</span>
                            </div>
                            <div class="bullet">
                                <i class="bi bi-check2-circle"></i>
                                <span>`selesai` untuk aduan yang sudah mendapat penanganan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main id="main">
        <section id="lapor" class="section-block">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <h2>Form Lapor</h2>
                    <p>Kirim aduan baru dengan format yang lebih rapi.</p>
                </div>

                @auth
                    <div class="row g-4 align-items-stretch">
                        <div class="col-lg-8" data-aos="fade-up">
                            <div class="frontend-surface">
                                <p class="form-note">
                                    Tulis informasi selengkap mungkin agar laporan Anda lebih cepat diverifikasi dan diteruskan.
                                </p>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form action="/pengaduan" method="post" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama pelapor" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="nik" id="nik" placeholder="NIK" required>
                                        </div>
                                        <div class="col-12">
                                            <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Lokasi kejadian" required>
                                        </div>
                                        <div class="col-12">
                                            <textarea class="form-control" name="isi_laporan" rows="5" placeholder="Jelaskan aduan Anda secara singkat, jelas, dan lengkap" required></textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="file-input">
                                                <i class="bi bi-image text-muted"></i>
                                                <input type="file" name="foto" id="foto" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <button @if (Auth::user()->level != 'masyarakat') disabled @endif class="submit-btn" type="submit">
                                            <i class="bi bi-send-fill me-2"></i>Kirim Laporan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="frontend-surface login-card">
                                <h3>Panduan singkat</h3>
                                <p>Gunakan lokasi yang spesifik, deskripsi yang mudah diverifikasi, dan unggah foto yang relevan agar laporan lebih cepat diproses.</p>

                                <div class="mb-3">
                                    <span class="eyebrow mb-2">
                                        <i class="bi bi-info-circle"></i>
                                        Catatan
                                    </span>
                                    <p class="mb-0 text-muted">Hanya akun dengan role `masyarakat` yang dapat mengirim laporan dari form ini.</p>
                                </div>

                                <a href="/daftar_aduan" class="helper-link">
                                    <span>Lihat daftar aduan lain</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="frontend-surface login-card" data-aos="fade-up">
                        <h3>Masuk terlebih dahulu untuk mengirim aduan</h3>
                        <p>Akses form laporan dibuka setelah Anda login. Setelah itu Anda bisa mengirim aduan baru dan memantau detailnya.</p>
                        <div class="hero-actions mb-0">
                            <a href="/login" class="hero-btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Login</span>
                            </a>
                            <a href="/register" class="hero-btn-secondary">
                                <i class="bi bi-person-plus"></i>
                                <span>Daftar akun</span>
                            </a>
                        </div>
                    </div>
                @endauth
            </div>
        </section>

        <section id="aduan-terbaru" class="section-block pt-0">
            <div class="container">
                <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4" data-aos="fade-up">
                    <div class="section-heading mb-0">
                        <h2>Aduan Terbaru</h2>
                        <p>Pantau laporan yang baru masuk secara lebih cepat.</p>
                    </div>
                    <a href="/daftar_aduan" class="see-more">
                        <span>Tampilkan lebih banyak</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($aduan as $key)
                        <div class="col-md-6 col-xl-4" data-aos="zoom-in-up">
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

                                    <p class="aduan-text">{{ \Illuminate\Support\Str::limit($key->isi_laporan, 110) }}</p>

                                    <div class="aduan-footer">
                                        <span>ID Aduan #{{ $key->id_pengaduan }}</span>
                                        <span class="read-more">Lihat detail <i class="bi bi-arrow-right-short"></i></span>
                                    </div>
                                </article>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <footer id="footer">
        <div class="container">
            <h3>Lapor Kang!</h3>
            <div class="copyright">
                &copy; Copyright <strong><span>Lapor Kang!</span></strong>. All Rights Reserved
            </div>
            <div class="credits">
                Designed by <a href="https:///">Ayokdwin</a>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <script src="{{ asset('Selecao') }}/assets/vendor/aos/aos.js"></script>
    <script src="{{ asset('Selecao') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        AOS.init();

        @if ($message = Session::get('success'))
            Swal.fire({
                icon: 'success',
                title: 'App said :',
                text: '{{ $message }}'
            })
        @endif
    </script>

    <script src="{{ asset('Selecao') }}/assets/js/main.js"></script>
</body>

</html>
