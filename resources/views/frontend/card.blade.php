<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="icon" type="image/x-icon" href="img/l__1_-removebg-preview.ico">
    <title>Detail Aduan</title>

    <link href="{{ asset('Selecao') }}/assets/img/favicon.png" rel="icon">
    <link href="{{ asset('Selecao') }}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-shared.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-detail.css" rel="stylesheet">
</head>

<body class="frontend-clean frontend-detail">
    @php
        $fotoPath = $pengaduan->foto ? asset('img/' . $pengaduan->foto) : null;
        $hasCoordinates = ! is_null($pengaduan->latitude) && ! is_null($pengaduan->longitude);
    @endphp

    <section class="detail-page">
        <div class="container detail-shell">
            <div class="mb-4">
                <a href="{{ URL::previous() }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="frontend-surface panel">
                <span class="eyebrow">
                    <i class="bi bi-journal-richtext"></i>
                    Detail Laporan
                </span>

                <h1 class="title">Aduan dari {{ $pengaduan->nama }}</h1>
                @if ($pengaduan->judul_laporan)
                    <p class="lead-text mb-2"><strong>{{ $pengaduan->judul_laporan }}</strong></p>
                @endif
                <p class="lead-text">
                    Laporan ini dikirim oleh masyarakat dan dapat dipantau status penanganannya beserta tanggapan petugas.
                </p>

                <div class="meta-grid">
                    <div class="meta-card">
                        <span class="meta-label">Tracking ID</span>
                        <div class="meta-value">#{{ $pengaduan->id_pengaduan }}</div>
                    </div>
                    <div class="meta-card">
                        <span class="meta-label">Tanggal Aduan</span>
                        <div class="meta-value">{{ date('d M Y', strtotime($pengaduan->tgl_pengaduan)) }}</div>
                    </div>
                    <div class="meta-card">
                        <span class="meta-label">Lokasi</span>
                        <div class="meta-value">{{ $pengaduan->alamat }}</div>
                    </div>
                    @if ($pengaduan->kelurahan || $pengaduan->kecamatan || $pengaduan->kabupaten_kota || $pengaduan->provinsi)
                        <div class="meta-card">
                            <span class="meta-label">Wilayah</span>
                            <div class="meta-value">
                                {{ $pengaduan->kelurahan ?? '-' }}, {{ $pengaduan->kecamatan ?? '-' }}, {{ $pengaduan->kabupaten_kota ?? '-' }}, {{ $pengaduan->provinsi ?? '-' }}
                            </div>
                        </div>
                    @endif
                    @if ($pengaduan->rt || $pengaduan->rw)
                        <div class="meta-card">
                            <span class="meta-label">RT/RW</span>
                            <div class="meta-value">{{ $pengaduan->rt ?? '-' }}/{{ $pengaduan->rw ?? '-' }}</div>
                        </div>
                    @endif
                    @if ($pengaduan->kategori)
                        <div class="meta-card">
                            <span class="meta-label">Kategori</span>
                            <div class="meta-value">{{ $pengaduan->kategori }}</div>
                        </div>
                    @endif
                    @if ($pengaduan->tanggal_kejadian)
                        <div class="meta-card">
                            <span class="meta-label">Tanggal Kejadian</span>
                            <div class="meta-value">{{ date('d M Y', strtotime($pengaduan->tanggal_kejadian)) }}</div>
                        </div>
                    @endif
                    <div class="meta-card">
                        <span class="meta-label">Status</span>
                        <div class="meta-value">
                            <span class="status-pill {{ $pengaduan->status }}">
                                <i class="bi bi-{{ $pengaduan->status == 'proses' ? 'hourglass-split' : 'check2-circle' }}"></i>
                                {{ $pengaduan->status }}
                            </span>
                        </div>
                    </div>
                    @if ($pengaduan->email->user->id ?? false)
                        <div class="meta-card">
                            <span class="meta-label">Email</span>
                            <div class="meta-value">{{ $pengaduan->email->user()->email ?? '-' }}</div>
                        </div>
                    @endif
                    @if ($pengaduan->no_hp->user->id ?? false)
                        <div class="meta-card">
                            <span class="meta-label">No. HP</span>
                            <div class="meta-value">{{ $pengaduan->no_hp->user()->no_hp ?? '-' }}</div>
                        </div>
                    @endif
                    @if ($hasCoordinates)
                        <div class="meta-card">
                            <span class="meta-label">Koordinat</span>
                            <div class="meta-value">{{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</div>
                        </div>
                    @endif
                </div>

                <div class="content-card">
                    <h2 class="section-title">Isi Laporan</h2>
                    <p class="report-text">{{ $pengaduan->isi_laporan }}</p>
                </div>

                @if ($hasCoordinates)
                    <div class="content-card">
                        <div class="location-head">
                            <div>
                                <h2 class="section-title mb-2">Titik Lokasi</h2>
                                <p class="lead-text mb-0">Lokasi laporan dipilih langsung dari peta saat pengaduan dibuat.</p>
                            </div>
                            <a href="https://www.openstreetmap.org/?mlat={{ $pengaduan->latitude }}&mlon={{ $pengaduan->longitude }}#map=17/{{ $pengaduan->latitude }}/{{ $pengaduan->longitude }}"
                                class="map-open-link" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-box-arrow-up-right"></i>
                                <span>Buka di peta</span>
                            </a>
                        </div>
                        <div id="detailMap" class="detail-map"
                            data-lat="{{ $pengaduan->latitude }}"
                            data-lng="{{ $pengaduan->longitude }}"></div>
                    </div>
                @endif

                @if ($fotoPath)
                    <div class="image-card">
                        <img src="{{ $fotoPath }}" alt="Foto aduan {{ $pengaduan->nama }}">
                        <div class="image-caption">
                            Bukti foto yang diunggah bersama laporan.
                        </div>
                    </div>
                @endif

                @if (Auth::check() && Auth::user()->level == 'administrator')
                    <div class="action-bar">
                        <button id="print" class="btn btn-danger">
                            <i class="bi bi-printer me-2"></i>Print
                        </button>
                    </div>
                @endif
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    @if ($tanggapan)
                        <div class="response-card">
                            <div class="response-head">
                                <div>
                                    <div class="eyebrow mb-3">
                                        <i class="bi bi-chat-square-text"></i>
                                        Tanggapan
                                    </div>
                                    <h2 class="response-name">{{ ucfirst($tanggapan->level) }}</h2>
                                    <p class="response-subtitle">
                                        Ditanggapi pada {{ date('d M Y', strtotime($tanggapan->tgl_tanggapan)) }}
                                    </p>
                                </div>
                                <div class="meta-card" style="min-width: 180px;">
                                    <span class="meta-label">ID Tanggapan</span>
                                    <div class="meta-value">#{{ $tanggapan->id_tanggapan }}</div>
                                </div>
                            </div>

                            <p class="response-text">{{ $tanggapan->tanggapan }}</p>
                        </div>
                    @else
                        <div class="empty-response">
                            <i class="bi bi-hourglass"></i>
                            <h3 class="h4 mb-2">Belum ada tanggapan</h3>
                            <p class="mb-0 text-muted">
                                Aduan ini sudah tercatat, tetapi petugas atau administrator belum memberikan balasan.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('Selecao') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const printButton = document.getElementById('print');
        const detailMap = document.getElementById('detailMap');

        if (printButton) {
            printButton.addEventListener('click', function () {
                window.print();
            });
        }

        if (detailMap && window.L) {
            const lat = parseFloat(detailMap.dataset.lat);
            const lng = parseFloat(detailMap.dataset.lng);

            if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                const map = L.map(detailMap, {
                    scrollWheelZoom: false,
                }).setView([lat, lng], 16);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                L.marker([lat, lng]).addTo(map);
            }
        }
    </script>
</body>

</html>
