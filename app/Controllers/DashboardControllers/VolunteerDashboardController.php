<?php

namespace App\Controllers\DashboardControllers;

use App\Core\BaseController;

class VolunteerDashboardController extends BaseController
{
    /**
     * Show volunteer dashboard
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        
        return $this->view('dashboard.volunteer', [
            'title' => 'Volunteer Hub | Dashboard'
        ]);
    }
}
