<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDonationPageFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'donation_kicker' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'donation_headline' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'donation_lead' => ['type' => 'TEXT', 'null' => true],
            'donation_sidebar_image_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'donation_sidebar_percent' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'donation_sidebar_text' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'donation_qris_image_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
        ]);

        $this->forge->addColumn('donations', [
            'payment_method' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'program_slug' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
        ]);
    }

    public function down()
    {
        foreach ([
            'donation_kicker', 'donation_headline', 'donation_lead',
            'donation_sidebar_image_url', 'donation_sidebar_percent', 'donation_sidebar_text',
            'donation_qris_image_url',
        ] as $col) {
            $this->forge->dropColumn('settings', $col);
        }

        $this->forge->dropColumn('donations', ['payment_method', 'program_slug']);
    }
}
