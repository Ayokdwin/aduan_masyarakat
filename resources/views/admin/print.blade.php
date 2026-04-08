<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Aduan</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('img/l__1_-removebg-preview.ico') }}">
    <link href="{{ asset('Selecao') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8fafc;
        }

        .print-shell {
            max-width: 1200px;
            margin: 2rem auto;
            background: #fff;
            border: 1px solid #dbe3ef;
            border-radius: 1rem;
            padding: 1.5rem;
        }

        @media print {
            body {
                background: #fff;
            }

            .print-shell {
                border: 0;
                margin: 0;
                max-width: none;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <div class="print-shell">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Laporan Aduan yang Masuk</h1>
                <p class="text-muted mb-0">Rekap data pengaduan masyarakat.</p>
            </div>
            <div class="text-muted small">Dicetak: {{ now()->format('d-m-Y H:i') }}</div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>No. HP</th>
                        <th>Isi laporan</th>
                        <th>Lokasi</th>
                        <th>Wilayah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aduan as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->tgl_pengaduan }}</td>
                            <td>{{ $row->nik }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->judul_laporan }}</td>
                            <td>{{ $row->kategori }}</td>
                            <td>{{ $row->no_hp }}</td>
                            <td>{{ $row->isi_laporan }}</td>
                            <td>{{ $row->alamat }}</td>
                            <td>{{ $row->kelurahan }}, {{ $row->kecamatan }}, {{ $row->kabupaten_kota }}, {{ $row->provinsi }} RT/RW {{ $row->rt }}/{{ $row->rw }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>
