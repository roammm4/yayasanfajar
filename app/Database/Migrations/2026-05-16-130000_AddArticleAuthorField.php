<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArticleAuthorField extends Migration
{
    public function up()
    {
        $this->forge->addColumn('articles', [
            'author' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('articles', 'author');
    }
}
