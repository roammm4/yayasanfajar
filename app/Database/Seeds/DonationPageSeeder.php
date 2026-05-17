<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DonationPageSeeder extends Seeder
{
    public function run()
    {
        $row = $this->db->table('settings')->get()->getRowArray();
        if (! $row) {
            return;
        }

        $this->db->table('settings')->where('id', $row['id'])->update([
            'donation_kicker' => 'DONASI',
            'donation_headline' => 'Titipkan kebaikan Anda di tangan yang amanah.',
            'donation_lead' => 'Setiap donasi tercatat, terlacak, dan dilaporkan secara terbuka. Pilih program atau berikan donasi umum.',
            'donation_sidebar_percent' => '100%',
            'donation_sidebar_text' => '95% dana tersalurkan langsung ke program.',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
