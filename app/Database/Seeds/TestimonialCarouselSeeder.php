<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Empat slide testimoni carousel sesuai desain Lovable.
 */
class TestimonialCarouselSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');
        $db = $this->db;

        $slides = [
            [
                'name' => 'Ustaz Imran',
                'role' => 'Mitra masjid — Sumbawa',
                'content' => 'Program Sahabat Masjid sangat membantu jamaah kami di pelosok. Pelaksanaannya profesional dan tulus sampai ke tujuan.',
                'slide_image' => 'https://images.unsplash.com/photo-1585102644122-bf805edd45cc?auto=format&fit=crop&w=1200&q=85',
                'avatar_color' => 'emerald',
                'sort_order' => 1,
            ],
            [
                'name' => 'Ibu Rahma',
                'role' => 'Penerima manfaat — Lombok',
                'content' => 'Berkat Beasiswa Fajar, anak saya bisa kembali bersekolah. Yayasan ini bukan sekadar bantuan, tapi keluarga yang menemani perjalanan kami.',
                'slide_image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1200&q=85',
                'avatar_color' => 'red',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pak Anwar',
                'role' => 'Donatur sejak 2019',
                'content' => 'Saya bisa melihat langsung ke mana donasi saya pergi. Transparansi inilah yang membuat saya terus berdonasi setiap bulan.',
                'slide_image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=85',
                'avatar_color' => 'orange',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sari Putri',
                'role' => 'Relawan Pendidikan',
                'content' => 'Mengajar anak-anak desa lewat Yayasan Fajar mengubah cara saya memandang hidup. Kebahagiaan mereka adalah energi terbaik.',
                'slide_image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
                'avatar_color' => 'amber',
                'sort_order' => 4,
            ],
        ];

        $names = array_column($slides, 'name');

        foreach ($slides as $row) {
            $existing = $db->table('testimonials')->where('name', $row['name'])->get()->getRowArray();
            $payload = $row + [
                'photo' => null,
                'is_published' => 1,
                'updated_at' => $now,
            ];

            if ($existing) {
                $db->table('testimonials')->where('id', $existing['id'])->update($payload);
            } else {
                $payload['created_at'] = $now;
                $db->table('testimonials')->insert($payload);
            }
        }

        $db->table('testimonials')->whereNotIn('name', $names)->update([
            'is_published' => 0,
            'updated_at' => $now,
        ]);
    }
}
