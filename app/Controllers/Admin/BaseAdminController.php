<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

abstract class BaseAdminController extends BaseController
{
    protected function view(string $path, array $data = []): string
    {
        $base = [
            'adminName' => (string) session('admin_name'),
            'backUrl' => $this->safeBackUrl(),
        ];

        return view('admin/' . $path, $base + $data);
    }

    protected function safeBackUrl(): string
    {
        $back = $this->request->getGet('back') ?? $this->request->getPost('back');
        if (is_string($back) && $back !== '' && str_starts_with($back, '/') && ! str_starts_with($back, '//')) {
            return $back;
        }

        return '/';
    }

    protected function redirectBack(string $fallback = '/'): RedirectResponse
    {
        return redirect()->to($this->safeBackUrl() ?: $fallback);
    }
}
