<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTestimonialCarouselFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('testimonials', [
            'role' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'slide_image' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'avatar_color' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'sort_order' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
        ]);
    }

    public function down()
    {
        foreach (['role', 'slide_image', 'avatar_color', 'sort_order'] as $col) {
            $this->forge->dropColumn('testimonials', $col);
        }
    }
}
