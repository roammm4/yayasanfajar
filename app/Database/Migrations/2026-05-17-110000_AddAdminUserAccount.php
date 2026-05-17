<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminUserAccount extends Migration
{
    private const ADMIN_EMAIL = 'admin@gmail.com';

    public function up()
    {
        $now = date('Y-m-d H:i:s');
        $passwordHash = password_hash('admin1234', PASSWORD_BCRYPT);

        $existing = $this->db->table('users')
            ->where('email', self::ADMIN_EMAIL)
            ->get()
            ->getRowArray();

        $payload = [
            'name' => 'Administrator',
            'email' => self::ADMIN_EMAIL,
            'password_hash' => $passwordHash,
            'is_active' => 1,
            'updated_at' => $now,
        ];

        if ($existing) {
            $this->db->table('users')->where('id', $existing['id'])->update($payload);
        } else {
            $payload['created_at'] = $now;
            $this->db->table('users')->insert($payload);
        }
    }

    public function down()
    {
        $this->db->table('users')->where('email', self::ADMIN_EMAIL)->delete();
    }
}
