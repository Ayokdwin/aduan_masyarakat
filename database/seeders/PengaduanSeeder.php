<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengaduanSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $rows = [
            [
                'nama' => 'Budi Santoso',
                'nik' => '3401011201010001',
                'alamat' => 'Malioboro, Yogyakarta',
                'isi_laporan' => 'Lampu penerangan jalan di sekitar trotoar mati sejak beberapa hari terakhir.',
                'foto' => '1hOKHsZfv9ugEspKh9iqs2GqJ-Screenshot (2).png',
                'status' => 'proses',
                'tgl_pengaduan' => now()->subDays(10)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Siti Aminah',
                'nik' => '3401011201010002',
                'alamat' => 'Jl. Kaliurang Km 8, Sleman',
                'isi_laporan' => 'Sampah menumpuk di pinggir jalan dan belum diangkut.',
                'foto' => '2EFvRBJ5chYmMMvG41FHcGTOW-Screenshot (4).png',
                'status' => 'selesai',
                'tgl_pengaduan' => now()->subDays(9)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Rina Kurnia',
                'nik' => '3401011201010003',
                'alamat' => 'Bantul Kota, Bantul',
                'isi_laporan' => 'Saluran drainase tersumbat sehingga air meluap saat hujan deras.',
                'foto' => '2YgM7bZeFDL8K2MEDUC9tCxms-Screenshot (6).png',
                'status' => 'proses',
                'tgl_pengaduan' => now()->subDays(8)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Andi Pratama',
                'nik' => '3401011201010004',
                'alamat' => 'Wonosari, Gunungkidul',
                'isi_laporan' => 'Jalan lingkungan berlubang dan membahayakan pengendara motor.',
                'foto' => '2js6B533J5EiOBGiRDha0BFoa-photo_2022-06-27_15-49-12.jpg',
                'status' => 'selesai',
                'tgl_pengaduan' => now()->subDays(7)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Dewi Lestari',
                'nik' => '3401011201010005',
                'alamat' => 'Kasihan, Bantul',
                'isi_laporan' => 'Air bersih di lingkungan warga sering mati pada pagi hari.',
                'foto' => '6dCPTSJRislLLb9e8tGjW3Pyu-photo_2022-06-27_15-49-12.jpg',
                'status' => 'proses',
                'tgl_pengaduan' => now()->subDays(6)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Fajar Nugroho',
                'nik' => '3401011201010006',
                'alamat' => 'Depok, Sleman',
                'isi_laporan' => 'Kemacetan parah terjadi setiap sore karena lampu lalu lintas tidak sinkron.',
                'foto' => '9UY6Lw2HGgRXbKbrTVGmm15DQ-photo_2022-06-27_15-49-12.jpg',
                'status' => 'selesai',
                'tgl_pengaduan' => now()->subDays(5)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Lina Marlina',
                'nik' => '3401011201010007',
                'alamat' => 'Kotagede, Yogyakarta',
                'isi_laporan' => 'Fasilitas tempat duduk di taman rusak dan perlu perbaikan.',
                'foto' => 'AX4JWZsCxyQWfchMYtZqcPTHS-Screenshot (3).png',
                'status' => 'proses',
                'tgl_pengaduan' => now()->subDays(4)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Hendra Saputra',
                'nik' => '3401011201010008',
                'alamat' => 'Prambanan, Sleman',
                'isi_laporan' => 'Marka jalan di persimpangan sudah memudar dan sulit terlihat malam hari.',
                'foto' => 'Cc8q72Zas4gEAWwqsaFd9YULX-photo_2022-06-27_15-49-12.jpg',
                'status' => 'selesai',
                'tgl_pengaduan' => now()->subDays(3)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Maya Putri',
                'nik' => '3401011201010009',
                'alamat' => 'Piyungan, Bantul',
                'isi_laporan' => 'Bau menyengat dari TPS sangat mengganggu warga sekitar.',
                'foto' => 'DQtlyjF83Miw57YQ0NizxNXPe-Screenshot (4).png',
                'status' => 'proses',
                'tgl_pengaduan' => now()->subDays(2)->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Rio Aditya',
                'nik' => '3401011201010010',
                'alamat' => 'Umbulharjo, Yogyakarta',
                'isi_laporan' => 'Pohon di pinggir jalan terlalu rimbun dan menutupi rambu lalu lintas.',
                'foto' => 'GZxISsPhhzShAJlrMODKcmah4-photo_2022-06-27_15-49-12.jpg',
                'status' => 'selesai',
                'tgl_pengaduan' => now()->subDay()->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('pengaduans')->insert($rows);
    }
}
