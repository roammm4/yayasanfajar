<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLandingSectionFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('settings', [
            'hero_image_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'about_kicker' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'about_headline' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'about_highlight' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'about_image_url' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'about_volunteers' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'about_year' => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'about_year_caption' => ['type' => 'TEXT', 'null' => true],
            'about_feature_1' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'about_feature_2' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'about_feature_3' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'vision_headline' => ['type' => 'VARCHAR', 'constraint' => 320, 'null' => true],
            'vision_highlight' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'vision_lead' => ['type' => 'TEXT', 'null' => true],
            'mission_item_1' => ['type' => 'TEXT', 'null' => true],
            'mission_item_2' => ['type' => 'TEXT', 'null' => true],
            'mission_item_3' => ['type' => 'TEXT', 'null' => true],
            'mission_item_4' => ['type' => 'TEXT', 'null' => true],
            'program_kicker' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'program_headline' => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'program_highlight' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'stat_donatur' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'stat_penerima' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'stat_program' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'stat_tahun' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
        ]);

        $this->forge->addColumn('programs', [
            'card_badge' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
        ]);
    }

    public function down()
    {
        foreach ([
            'hero_image_url',
            'about_kicker',
            'about_headline',
            'about_highlight',
            'about_image_url',
            'about_volunteers',
            'about_year',
            'about_year_caption',
            'about_feature_1',
            'about_feature_2',
            'about_feature_3',
            'vision_headline',
            'vision_highlight',
            'vision_lead',
            'mission_item_1',
            'mission_item_2',
            'mission_item_3',
            'mission_item_4',
            'program_kicker',
            'program_headline',
            'program_highlight',
            'stat_donatur',
            'stat_penerima',
            'stat_program',
            'stat_tahun',
        ] as $col) {
            $this->forge->dropColumn('settings', $col);
        }

        $this->forge->dropColumn('programs', 'card_badge');
    }
}
