<?php

namespace App\Controllers\Admin;

use App\Services\AnalyticsService;

class DashboardController extends BaseAdminController
{
    public function index(): string
    {
        return $this->view('dashboard/index', [
            'metaTitle' => 'Analytics Website',
            'stats' => (new AnalyticsService())->dashboardPayload(),
        ]);
    }
}
