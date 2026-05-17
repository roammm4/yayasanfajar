<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFooterSettings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'footer_description' => ['type' => 'TEXT', 'null' => true],
            'footer_legal_note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'social_instagram_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'social_facebook_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'social_youtube_url' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down()
    {
        foreach (['footer_description', 'footer_legal_note', 'social_instagram_url', 'social_facebook_url', 'social_youtube_url'] as $col) {
            $this->forge->dropColumn('settings', $col);
        }
    }
}
