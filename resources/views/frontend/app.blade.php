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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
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
                            <div class="hero-stat">
                                <span class="value">{{ $average_processing_time }}</span>
                                <p class="label">Rata-rata waktu dikerjakan</p>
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
                                            <label for="nama" class="form-label fw-semibold">Nama pelapor</label>
                                            <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="nik" class="form-label fw-semibold">NIK</label>
                                            <input type="text" class="form-control" name="nik" id="nik" placeholder="16 digit NIK" value="{{ old('nik') }}" inputmode="numeric" pattern="[0-9]{16,20}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email" class="form-label fw-semibold">Email</label>
                                            <input type="email" name="email" class="form-control" id="email" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="no_hp" class="form-label fw-semibold">No. HP</label>
                                            <input type="text" name="no_hp" class="form-control" id="no_hp" placeholder="08xxxxxxxxxx" value="{{ old('no_hp') }}" inputmode="tel" required>
                                        </div>
                                        <div class="col-md-8">
                                            <label for="judul_laporan" class="form-label fw-semibold">Judul laporan</label>
                                            <input type="text" name="judul_laporan" class="form-control" id="judul_laporan" placeholder="Contoh: Jalan rusak di depan pasar" value="{{ old('judul_laporan') }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="kategori" class="form-label fw-semibold">Kategori aduan</label>
                                            <select name="kategori" id="kategori" class="form-select" required>
                                                <option value="">Pilih kategori</option>
                                                <option value="Infrastruktur" @selected(old('kategori') == 'Infrastruktur')>Infrastruktur</option>
                                                <option value="Lingkungan" @selected(old('kategori') == 'Lingkungan')>Lingkungan</option>
                                                <option value="Keamanan" @selected(old('kategori') == 'Keamanan')>Keamanan</option>
                                                <option value="Pelayanan Publik" @selected(old('kategori') == 'Pelayanan Publik')>Pelayanan Publik</option>
                                                <option value="Kebersihan" @selected(old('kategori') == 'Kebersihan')>Kebersihan</option>
                                                <option value="Lainnya" @selected(old('kategori') == 'Lainnya')>Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="tanggal_kejadian" class="form-label fw-semibold">Tanggal kejadian</label>
                                            <input type="date" name="tanggal_kejadian" class="form-control" id="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" max="{{ now()->format('Y-m-d') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="provinsi" class="form-label fw-semibold">Provinsi</label>
                                            <input type="text" name="provinsi" class="form-control" id="provinsi" placeholder="Provinsi" value="{{ old('provinsi') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="kabupaten_kota" class="form-label fw-semibold">Kabupaten/Kota</label>
                                            <input type="text" name="kabupaten_kota" class="form-control" id="kabupaten_kota" placeholder="Kabupaten atau kota" value="{{ old('kabupaten_kota') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="kecamatan" class="form-label fw-semibold">Kecamatan</label>
                                            <input type="text" name="kecamatan" class="form-control" id="kecamatan" placeholder="Kecamatan" value="{{ old('kecamatan') }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="kelurahan" class="form-label fw-semibold">Kelurahan/Desa</label>
                                            <input type="text" name="kelurahan" class="form-control" id="kelurahan" placeholder="Kelurahan atau desa" value="{{ old('kelurahan') }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="rt" class="form-label fw-semibold">RT</label>
                                            <input type="text" name="rt" class="form-control" id="rt" placeholder="001" value="{{ old('rt') }}" inputmode="numeric" pattern="[0-9]{1,3}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="rw" class="form-label fw-semibold">RW</label>
                                            <input type="text" name="rw" class="form-control" id="rw" placeholder="001" value="{{ old('rw') }}" inputmode="numeric" pattern="[0-9]{1,3}" required>
                                        </div>
                                        <div class="col-12">
                                            <label for="alamat" class="form-label fw-semibold">Alamat atau lokasi kejadian</label>
                                            <input type="text" class="form-control" name="alamat" id="alamat" placeholder="Lokasi kejadian" value="{{ old('alamat') }}" required>
                                            <div class="form-text">Alamat akan terisi otomatis setelah Anda memilih titik di peta, lalu masih bisa diedit manual bila perlu.</div>
                                            <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude') }}">
                                            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude') }}">
                                        </div>
                                        <div class="col-12">
                                            <div class="map-picker-card">
                                                <div class="map-picker-head">
                                                    <div>
                                                        <h3 class="map-picker-title">Pilih titik di peta</h3>
                                                        <p class="map-picker-text mb-0">Klik peta atau pakai lokasi saat ini untuk mengisi alamat dengan lebih akurat.</p>
                                                    </div>
                                                    <button type="button" class="map-action-btn" id="useCurrentLocation">
                                                        <i class="bi bi-crosshair"></i>
                                                        <span>Lokasi saya</span>
                                                    </button>
                                                </div>
                                                <div id="reportMap" class="report-map" aria-label="Peta lokasi laporan"></div>
                                                <div class="row g-3 mt-1">
                                                    <div class="col-md-6">
                                                        <label for="latitudeDisplay" class="form-label fw-semibold">Latitude</label>
                                                        <input type="text" id="latitudeDisplay" class="form-control" value="{{ old('latitude') }}" placeholder="Pilih titik di peta" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="longitudeDisplay" class="form-label fw-semibold">Longitude</label>
                                                        <input type="text" id="longitudeDisplay" class="form-control" value="{{ old('longitude') }}" placeholder="Pilih titik di peta" readonly>
                                                    </div>
                                                </div>
                                                <div class="map-picker-footer">
                                                    <span id="mapStatus" class="map-status">Belum ada titik dipilih. Klik peta untuk menentukan lokasi aduan.</span>
                                                    <a href="#" id="openInMaps" class="map-link d-none" target="_blank" rel="noopener noreferrer">
                                                        <i class="bi bi-box-arrow-up-right"></i>
                                                        <span>Buka di OpenStreetMap</span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="isi_laporan" class="form-label fw-semibold">Isi laporan</label>
                                            <textarea class="form-control" name="isi_laporan" id="isi_laporan" rows="5" placeholder="Jelaskan aduan Anda secara singkat, jelas, dan lengkap" required>{{ old('isi_laporan') }}</textarea>
                                            <div class="form-text">Minimal 20 karakter agar kronologi dan kebutuhan penanganan lebih jelas.</div>
                                        </div>
                                        <div class="col-12">
                                            <label for="foto" class="form-label fw-semibold">Foto pendukung</label>
                                            <div class="file-input">
                                                <i class="bi bi-image text-muted"></i>
                                                <input type="file" name="foto" id="foto" required>
                                            </div>
                                            <div class="form-text">Unggah foto bukti dalam format gambar dengan ukuran maksimal 2 MB.</div>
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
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

        const addressInput = document.getElementById('alamat');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const latitudeDisplay = document.getElementById('latitudeDisplay');
        const longitudeDisplay = document.getElementById('longitudeDisplay');
        const mapStatus = document.getElementById('mapStatus');
        const openInMaps = document.getElementById('openInMaps');
        const useCurrentLocation = document.getElementById('useCurrentLocation');
        const mapElement = document.getElementById('reportMap');

        if (mapElement && window.L) {
            const defaultCoords = [-7.7956, 110.3695];
            const initialLat = parseFloat(latitudeInput.value);
            const initialLng = parseFloat(longitudeInput.value);
            const hasInitialCoords = !Number.isNaN(initialLat) && !Number.isNaN(initialLng);
            const map = L.map(mapElement, {
                scrollWheelZoom: false,
            }).setView(hasInitialCoords ? [initialLat, initialLng] : defaultCoords, hasInitialCoords ? 15 : 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            let marker = null;

            const updateMapLink = (lat, lng) => {
                openInMaps.href = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=17/${lat}/${lng}`;
                openInMaps.classList.remove('d-none');
            };

            const updateMarker = (lat, lng) => {
                if (!marker) {
                    marker = L.marker([lat, lng]).addTo(map);
                } else {
                    marker.setLatLng([lat, lng]);
                }

                latitudeInput.value = lat.toFixed(7);
                longitudeInput.value = lng.toFixed(7);
                latitudeDisplay.value = lat.toFixed(7);
                longitudeDisplay.value = lng.toFixed(7);
                updateMapLink(lat, lng);
            };

            const setStatus = (message, isError = false) => {
                mapStatus.textContent = message;
                mapStatus.classList.toggle('is-error', isError);
            };

            const reverseGeocode = async (lat, lng) => {
                setStatus('Mengambil detail alamat dari titik yang dipilih...');

                try {
                    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`);

                    if (!response.ok) {
                        throw new Error('reverse-geocoding-failed');
                    }

                    const data = await response.json();
                    const resolvedAddress = data.display_name || `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

                    addressInput.value = resolvedAddress;
                    setStatus(`Titik dipilih: ${lat.toFixed(5)}, ${lng.toFixed(5)}`);
                } catch (error) {
                    addressInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                    setStatus('Titik tersimpan, tetapi alamat detail tidak berhasil diambil. Anda masih bisa edit alamat manual.', true);
                }
            };

            const chooseLocation = async (lat, lng, zoom = 16) => {
                updateMarker(lat, lng);
                map.setView([lat, lng], zoom);
                await reverseGeocode(lat, lng);
            };

            map.on('click', async (event) => {
                await chooseLocation(event.latlng.lat, event.latlng.lng);
            });

            useCurrentLocation?.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    setStatus('Browser ini tidak mendukung geolocation.', true);
                    return;
                }

                setStatus('Mengambil lokasi perangkat...');

                navigator.geolocation.getCurrentPosition(async (position) => {
                    await chooseLocation(position.coords.latitude, position.coords.longitude);
                }, () => {
                    setStatus('Lokasi perangkat tidak bisa diakses. Silakan klik titik di peta.', true);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                });
            });

            if (hasInitialCoords) {
                updateMarker(initialLat, initialLng);
                setStatus(`Titik tersimpan: ${initialLat.toFixed(5)}, ${initialLng.toFixed(5)}`);
            }
        }
    </script>

    <script src="{{ asset('Selecao') }}/assets/js/main.js"></script>
</body>

</html>
