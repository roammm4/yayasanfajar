<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePageAnalyticsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'page_type' => ['type' => 'VARCHAR', 'constraint' => 40],
            'article_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'program_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'visitor_hash' => ['type' => 'VARCHAR', 'constraint' => 64],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['page_type', 'created_at']);
        $this->forge->addKey(['article_id', 'created_at']);
        $this->forge->addKey('created_at');
        $this->forge->createTable('page_analytics', true);
    }

    public function down()
    {
        $this->forge->dropTable('page_analytics', true);
    }
}
