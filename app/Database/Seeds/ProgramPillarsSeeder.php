<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Menambahkan tiga pilar program (Pendidikan, Sosial, Keummatan) jika slug belum ada.
 */
class ProgramPillarsSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $db = $this->db;

        $pillars = [
            [
                'title' => 'Pendidikan',
                'slug' => 'pendidikan',
                'summary' => 'Beasiswa, perpustakaan keliling, dan bimbingan belajar untuk anak-anak Indonesia.',
                'description' => 'Program pendidikan mencakup beasiswa, akses buku, dan pendampingan belajar.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=900&q=85',
                'card_badge' => '320 siswa',
                'is_published' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Sosial',
                'slug' => 'sosial',
                'summary' => 'Bantuan pangan, kesehatan, dan tanggap bencana untuk komunitas terdampak.',
                'description' => 'Program sosial menyalurkan bantuan tepat sasaran dan tanggap darurat.',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=85',
                'card_badge' => '1.840 keluarga',
                'is_published' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Keummatan',
                'slug' => 'keummatan',
                'summary' => 'Pembinaan, dakwah, dan pemberdayaan masjid serta majelis di pelosok daerah.',
                'description' => 'Program keummatan memperkuat peran masjid dan lembaga keagamaan.',
                'image' => 'https://images.unsplash.com/photo-1585102644122-bf805edd45cc?auto=format&fit=crop&w=900&q=85',
                'card_badge' => '62 masjid',
                'is_published' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($pillars as $row) {
            if ($db->table('programs')->where('slug', $row['slug'])->countAllResults() > 0) {
                continue;
            }
            $db->table('programs')->insert($row);
        }
    }
}
