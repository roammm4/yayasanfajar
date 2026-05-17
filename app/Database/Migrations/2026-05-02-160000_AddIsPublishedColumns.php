<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambahkan kolom is_published jika tabel sudah ada dari skema lama
 * (tanpa kolom ini) agar selaras dengan Model & Query aplikasi.
 */
class AddIsPublishedColumns extends Migration
{
    public function up(): void
    {
        $db = $this->db;

        foreach (['programs', 'articles', 'testimonials'] as $table) {
            if (! $db->tableExists($table)) {
                continue;
            }

            if ($db->fieldExists('is_published', $table)) {
                continue;
            }

            $this->forge->addColumn($table, [
                'is_published' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => false,
                ],
            ]);

            $db->table($table)->update(['is_published' => 1]);
        }
    }

    public function down(): void
    {
        $db = $this->db;

        foreach (['programs', 'articles', 'testimonials'] as $table) {
            if (! $db->tableExists($table) || ! $db->fieldExists('is_published', $table)) {
                continue;
            }

            $this->forge->dropColumn($table, 'is_published');
        }
    }
}
