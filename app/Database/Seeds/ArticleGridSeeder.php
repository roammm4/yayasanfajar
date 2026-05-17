<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ArticleGridSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $now = date('Y-m-d H:i:s');

        $items = [
            [
                'title' => 'Distribusi 1.000 Paket Sembako Ramadan ke 14 Kota',
                'slug' => 'distribusi-1000-paket-sembako-ramadan-ke-14-kota',
                'excerpt' => 'Ribuan keluarga prasejahtera menerima bantuan sembako menjelang bulan suci Ramadan.',
                'content' => '<p>Tim Yayasan Fajar menyebar paket sembako ke 14 kota di Indonesia. Setiap paket memuat kebutuhan pokok yang disusun berdasarkan kebutuhan lokal dan koordinasi dengan relawan setempat.</p><p>Kegiatan ini menjadi bagian dari komitmen yayasan untuk memastikan bantuan tepat sasaran dan terdokumentasi dengan baik.</p>',
                'category' => 'Sosial',
                'published_at' => '2026-03-28 10:00:00',
            ],
            [
                'title' => 'Pembangunan 5 Masjid di NTT Resmi Rampung',
                'slug' => 'pembangunan-5-masjid-di-ntt-resmi-rampung',
                'excerpt' => 'Lima masjid baru diresmikan untuk memperkuat kegiatan keumatan dan pemberdayaan masyarakat.',
                'content' => '<p>Pembangunan lima masjid di Nusa Tenggara Timur telah rampung dan diserahkan kepada masyarakat. Proyek ini melibatkan donatur, relawan, serta tokoh setempat.</p><p>Ke depan, masjid akan menjadi pusat kegiatan pendidikan agama dan sosial bagi warga sekitar.</p>',
                'category' => 'Keumatan',
                'published_at' => '2026-03-14 09:00:00',
            ],
            [
                'title' => 'Yayasan Fajar Raih Penghargaan NGO Transparansi 2026',
                'slug' => 'yayasan-fajar-raih-penghargaan-ngo-transparansi-2026',
                'excerpt' => 'Penghargaan ini mengakui komitmen yayasan dalam pelaporan dan tata kelola donasi.',
                'content' => '<p>Yayasan Fajar menerima penghargaan NGO Transparansi 2026 atas praktik pelaporan keuangan dan program yang terbuka kepada publik.</p>',
                'category' => 'Internal',
                'author' => 'Tim Redaksi Fajar',
                'published_at' => '2026-03-02 10:00:00',
            ],
            [
                'title' => 'Pelatihan Guru PAUD Gratis untuk 80 Peserta',
                'slug' => 'pelatihan-guru-paud-gratis-untuk-80-peserta',
                'excerpt' => 'Program peningkatan kompetensi guru PAUD digelar di tiga provinsi.',
                'content' => '<p>Yayasan Fajar mengadakan pelatihan gratis bagi 80 guru PAUD dari berbagai daerah. Materi meliputi metode belajar aktif, literasi awal, dan pengelolaan kelas inklusif.</p>',
                'category' => 'Pendidikan',
                'published_at' => '2026-03-15 08:30:00',
            ],
            [
                'title' => 'Laporan Transparansi Donasi Triwulan I 2026',
                'slug' => 'laporan-transparansi-donasi-triwulan-i-2026',
                'excerpt' => 'Ringkasan penyaluran dana donasi triwulan pertama telah dipublikasikan.',
                'content' => '<p>Yayasan Fajar merilis laporan triwulan I 2026 yang merinci alokasi donasi untuk program pendidikan, sosial, dan operasional internal. Laporan dapat diunduh melalui kanal resmi yayasan.</p>',
                'category' => 'Internal',
                'published_at' => '2026-03-10 14:00:00',
            ],
            [
                'title' => 'Bantuan Medis untuk Korban Banjir Bandang',
                'slug' => 'bantuan-medis-untuk-korban-banjir-bandang',
                'excerpt' => 'Tim medis yayasan memberikan layanan kesehatan gratis di daerah terdampak.',
                'content' => '<p>Setelah banjir bandang, tim medis Yayasan Fajar turun langsung ke lokasi untuk memberikan pemeriksaan, obat-obatan, dan edukasi kesehatan lingkungan.</p>',
                'category' => 'Sosial',
                'published_at' => '2026-03-05 11:00:00',
            ],
            [
                'title' => 'Program Tahfidz untuk 50 Santri Yatim',
                'slug' => 'program-tahfidz-untuk-50-santri-yatim',
                'excerpt' => 'Beasiswa tahfidz dibuka bagi santri yatim dari lima pesantren mitra.',
                'content' => '<p>Program tahfidz memberikan dukungan biaya pendidikan, asrama, dan pendampingan bagi 50 santri yatim. Seleksi dilakukan bersama pesantren mitra yayasan.</p>',
                'category' => 'Keumatan',
                'published_at' => '2026-02-28 09:00:00',
            ],
        ];

        foreach ($items as $item) {
            $existing = $db->table('articles')->where('slug', $item['slug'])->get()->getRowArray();

            $payload = array_merge($item, [
                'author' => $item['author'] ?? 'Tim Redaksi Fajar',
                'is_featured' => 0,
                'is_published' => 1,
                'updated_at' => $now,
            ]);

            if ($existing) {
                $db->table('articles')->where('id', $existing['id'])->update($payload);
            } else {
                $payload['created_at'] = $now;
                $db->table('articles')->insert($payload);
            }
        }
    }
}
