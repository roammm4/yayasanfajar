<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCtaBannerSettings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'cta_kicker' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'cta_title' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'cta_highlight' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'cta_description' => ['type' => 'TEXT', 'null' => true],
            'cta_bg_image_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
        ]);
    }

    public function down()
    {
        foreach (['cta_kicker', 'cta_title', 'cta_highlight', 'cta_description', 'cta_bg_image_url'] as $col) {
            $this->forge->dropColumn('settings', $col);
        }
    }
}
