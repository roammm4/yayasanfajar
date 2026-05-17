<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddContactPageFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'contact_kicker' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'contact_headline' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'contact_highlight' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'contact_lead' => ['type' => 'TEXT', 'null' => true],
            'contact_map_embed_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
        ]);

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 120],
            'email' => ['type' => 'VARCHAR', 'constraint' => 120],
            'subject' => ['type' => 'VARCHAR', 'constraint' => 200],
            'message' => ['type' => 'TEXT'],
            'is_read' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => false],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('is_read');
        $this->forge->addKey('created_at');
        $this->forge->createTable('contact_messages', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        foreach (['contact_kicker', 'contact_headline', 'contact_highlight', 'contact_lead', 'contact_map_embed_url'] as $col) {
            $this->forge->dropColumn('settings', $col);
        }

        $this->forge->dropTable('contact_messages', true);
    }
}
