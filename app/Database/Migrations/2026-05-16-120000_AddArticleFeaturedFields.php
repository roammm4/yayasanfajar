<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArticleFeaturedFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('articles', [
            'category' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'is_featured' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);

        $this->forge->addKey('is_featured');
    }

    public function down()
    {
        $this->forge->dropColumn('articles', ['category', 'is_featured']);
    }
}
