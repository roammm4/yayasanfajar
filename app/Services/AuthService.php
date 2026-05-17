<?php

namespace App\Services;

use App\Models\UserModel;

class AuthService
{
    public function attempt(string $email, string $password): bool
    {
        $user = (new UserModel())
            ->where('email', strtolower(trim($email)))
            ->where('is_active', 1)
            ->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return false;
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'admin_id' => (int) $user['id'],
            'admin_name' => (string) $user['name'],
            'admin_last_activity' => time(),
        ]);

        (new UserModel())->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return true;
    }

    public function logout(): void
    {
        session()->remove(['admin_id', 'admin_name', 'admin_last_activity']);
        session()->regenerate(true);
    }
}
