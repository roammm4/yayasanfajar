<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $adminId = $session->get('admin_id');
        $lastActivity = (int) $session->get('admin_last_activity');

        if (! $adminId) {
            return redirect()->to('/admin/login');
        }

        $timeout = 1800;
        if ($lastActivity > 0 && (time() - $lastActivity) > $timeout) {
            $session->remove(['admin_id', 'admin_name', 'admin_last_activity']);
            return redirect()->to('/admin/login')->with('error', 'Sesi berakhir. Silakan login kembali.');
        }

        $session->set('admin_last_activity', time());
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
