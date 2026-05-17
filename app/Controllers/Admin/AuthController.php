<?php

namespace App\Controllers\Admin;

use App\Services\AuthService;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseAdminController
{
    public function login(): string
    {
        return view('admin/auth/login', ['metaTitle' => 'Login Admin']);
    }

    public function attempt(): RedirectResponse
    {
        $rules = [
            'email' => 'required|valid_email|max_length[120]',
            'password' => 'required|min_length[8]|max_length[120]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ok = (new AuthService())->attempt(
            (string) $this->request->getPost('email'),
            (string) $this->request->getPost('password')
        );

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        return redirect()->to('/')->with('success', 'Login berhasil. Mode edit aktif di website.');
    }

    public function logout(): RedirectResponse
    {
        (new AuthService())->logout();
        return redirect()->to('/')->with('success', 'Anda berhasil logout.');
    }
}
