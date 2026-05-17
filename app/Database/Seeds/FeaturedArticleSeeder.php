<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FeaturedArticleSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $now = date('Y-m-d H:i:s');
        $publishedAt = '2026-04-12 09:00:00';

        $db->table('articles')->update(['is_featured' => 0]);

        $content = <<<'HTML'
<p>Program Beasiswa Fajar 2026 resmi disalurkan kepada 320 siswa dari 18 provinsi di Indonesia. Program ini menjadi wujud nyata dukungan donatur yang ingin memastikan anak-anak dari keluarga kurang mampu tetap melanjutkan pendidikan formal.</p>
<p>Seleksi penerima dilakukan secara transparan bersama sekolah mitra dan komunitas setempat. Setiap penerima mendapat pendampingan akademik, pemantauan berkala, serta akses ke kegiatan pengembangan karakter selama satu tahun ajaran.</p>
<blockquote><p>"Pendidikan adalah investasi jangka panjang bagi bangsa. Melalui beasiswa ini, kami ingin membuka pintu harapan bagi generasi penerus," ujar Ketua Yayasan Fajar.</p></blockquote>
<p>Dukungan donatur individu dan mitra korporasi menjadi tulang punggung keberlanjutan program. Yayasan Fajar berkomitmen mempublikasikan laporan penyaluran secara berkala agar setiap kontribusi dapat dipertanggungjawabkan.</p>
HTML;

        $existing = $db->table('articles')
            ->where('slug', '320-siswa-resmi-terima-beasiswa-fajar-2026')
            ->get()
            ->getRowArray();

        $payload = [
            'title' => '320 Siswa Resmi Terima Beasiswa Fajar 2026',
            'slug' => '320-siswa-resmi-terima-beasiswa-fajar-2026',
            'excerpt' => 'Tahun ini, lebih banyak anak Indonesia berkesempatan melanjutkan pendidikan berkat dukungan ribuan donatur setia.',
            'content' => $content,
            'category' => 'Pendidikan',
            'author' => 'Tim Redaksi Fajar',
            'is_featured' => 1,
            'is_published' => 1,
            'published_at' => $publishedAt,
            'updated_at' => $now,
        ];

        if ($existing) {
            $db->table('articles')->where('id', $existing['id'])->update($payload);
        } else {
            $payload['created_at'] = $now;
            $db->table('articles')->insert($payload);
        }
    }
}
