<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'hero_badge' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'hero_title' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'hero_description' => ['type' => 'TEXT', 'null' => true],
            'cta_text' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'about_content' => ['type' => 'LONGTEXT', 'null' => true],
            'vision_content' => ['type' => 'LONGTEXT', 'null' => true],
            'mission_content' => ['type' => 'LONGTEXT', 'null' => true],
            'contact_address' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'contact_wa' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'contact_email' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => false],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('settings', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('settings', true);
    }
}
