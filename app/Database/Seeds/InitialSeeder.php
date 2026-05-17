<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $db = $this->db;

        $db->table('users')->ignore(true)->insert([
            'name' => 'Super Admin',
            'email' => 'admin@yayasanfajar.org',
            'password_hash' => password_hash('Admin123!@#', PASSWORD_BCRYPT),
            'is_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if ($db->table('settings')->countAllResults() === 0) {
            $db->table('settings')->insert([
                'hero_badge' => 'LEMBAGA RESMI & TERVERIFIKASI',
                'hero_title' => 'Menyalakan Harapan, Membangun Masa Depan.',
                'hero_description' => 'Yayasan Fajar hadir sebagai jembatan kebaikan — menyatukan donatur, relawan, dan penerima manfaat dalam gerakan sosial yang transparan, terukur, dan berkelanjutan.',
                'hero_image_url' => null,
                'cta_text' => 'Donasi Sekarang',
                'about_kicker' => 'TENTANG KAMI',
                'about_headline' => 'Sebuah ikhtiar kolektif untuk Indonesia yang lebih bercahaya.',
                'about_highlight' => 'bercahaya.',
                'about_image_url' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85',
                'about_volunteers' => '200+',
                'about_year' => '2014',
                'about_year_caption' => 'Berdiri & terdaftar resmi di Kemenkumham RI',
                'about_feature_1' => 'Amanah',
                'about_feature_2' => 'Empati',
                'about_feature_3' => 'Berdampak',
                'about_content' => 'Yayasan Fajar lahir dari keyakinan bahwa setiap orang berhak atas kesempatan yang setara — pendidikan yang layak, kehidupan yang bermartabat, dan kepedulian yang tulus. Kami menjembatani niat baik menjadi aksi nyata yang terukur.',
                'vision_content' => 'Menjadi yayasan terpercaya yang menghadirkan dampak sosial berkelanjutan.',
                'vision_headline' => 'Menjadi cahaya kebaikan yang menerangi setiap pelosok negeri.',
                'vision_highlight' => 'negeri.',
                'vision_lead' => 'Mewujudkan masyarakat Indonesia yang berdaya, berilmu, dan berbagi — dimulai dari satu langkah kecil yang konsisten, bersama-sama.',
                'mission_content' => '',
                'mission_item_1' => 'Memberikan akses pendidikan yang layak bagi anak prasejahtera.',
                'mission_item_2' => 'Menyalurkan bantuan sosial yang tepat sasaran dan transparan.',
                'mission_item_3' => 'Memberdayakan komunitas melalui program berkelanjutan.',
                'mission_item_4' => 'Membangun ekosistem keummatan yang inklusif dan kokoh.',
                'program_kicker' => 'PROGRAM & KEGIATAN',
                'program_headline' => 'Tiga pilar gerakan, satu tujuan.',
                'program_highlight' => 'satu tujuan',
                'stat_donatur' => '12.480+',
                'stat_penerima' => '37.520',
                'stat_program' => '84',
                'stat_tahun' => '12',
                'contact_kicker' => 'HUBUNGI KAMI',
                'contact_headline' => 'Mari berbincang & berbagi',
                'contact_highlight' => 'kebaikan.',
                'contact_lead' => 'Tim kami siap merespon pertanyaan, kerja sama, atau permohonan bantuan Anda dalam 1×24 jam.',
                'contact_address' => 'Jl. Harapan No. 17, Jakarta Selatan, Indonesia',
                'contact_wa' => '6281234567890',
                'contact_email' => 'halo@yayasanfajar.org',
                'footer_description' => 'Yayasan Fajar adalah lembaga sosial yang berkomitmen menyalakan harapan melalui pendidikan, kepedulian sosial, dan keumatan.',
                'footer_legal_note' => 'Terdaftar resmi • SK Kemenkumham • NPWP aktif',
                'updated_at' => $now,
            ]);
        }

        if ($db->table('programs')->countAllResults() === 0) {
            $db->table('programs')->insertBatch([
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
            ]);
        }

        if ($db->table('articles')->countAllResults() === 0) {
            $db->table('articles')->insert([
                'title' => 'Yayasan Fajar Resmikan Program Sosial 2026',
                'slug' => 'yayasan-fajar-resmikan-program-sosial-2026',
                'excerpt' => 'Program sosial 2026 resmi diluncurkan dengan fokus pendidikan dan kesehatan.',
                'content' => '<p>Yayasan Fajar meluncurkan program sosial tahunan untuk memperluas jangkauan penerima manfaat.</p>',
                'is_published' => 1,
                'published_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($db->table('testimonials')->countAllResults() === 0) {
            $db->table('testimonials')->insert([
                'name' => 'Rina Aulia',
                'content' => 'Program Yayasan Fajar sangat membantu pendidikan anak kami.',
                'is_published' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
