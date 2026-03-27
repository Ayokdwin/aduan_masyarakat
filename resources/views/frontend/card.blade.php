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
    <link href="{{ asset('Selecao') }}/assets/css/frontend-shared.css" rel="stylesheet">
    <link href="{{ asset('Selecao') }}/assets/css/frontend-detail.css" rel="stylesheet">
</head>

<body class="frontend-clean frontend-detail">
    @php
        $fotoPath = $pengaduan->foto ? asset('img/' . $pengaduan->foto) : null;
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
                    <div class="meta-card">
                        <span class="meta-label">Status</span>
                        <div class="meta-value">
                            <span class="status-pill {{ $pengaduan->status }}">
                                <i class="bi bi-{{ $pengaduan->status == 'proses' ? 'hourglass-split' : 'check2-circle' }}"></i>
                                {{ $pengaduan->status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h2 class="section-title">Isi Laporan</h2>
                    <p class="report-text">{{ $pengaduan->isi_laporan }}</p>
                </div>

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
    <script>
        const printButton = document.getElementById('print');

        if (printButton) {
            printButton.addEventListener('click', function () {
                window.print();
            });
        }
    </script>
</body>

</html>
