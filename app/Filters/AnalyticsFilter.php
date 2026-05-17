<?php

namespace App\Filters;

use App\Services\AnalyticsService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AnalyticsFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if ($response->getStatusCode() !== 200) {
            return;
        }

        if (! method_exists($request, 'getMethod') || strtolower($request->getMethod()) !== 'get') {
            return;
        }

        try {
            (new AnalyticsService())->recordFromRequest($request);
        } catch (\Throwable) {
            // Analytics must not break public pages.
        }
    }
}
