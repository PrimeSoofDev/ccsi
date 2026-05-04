<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;

class VolunteerController extends BaseController
{
    /**
     * Show volunteer sign-up page
     */
    public function index($request, $params)
    {
        return $this->view('pages.volunteer', [
            'title' => 'Volunteer with CCSI',
            'roles' => [
                ['id' => 'education', 'name' => 'Education Mentor'],
                ['id' => 'healthcare', 'name' => 'Healthcare Assistant'],
                ['id' => 'advocacy', 'name' => 'Community Advocate'],
                ['id' => 'admin', 'name' => 'Administrative Support'],
            ]
        ]);
    }

    /**
     * Handle volunteer application submission
     */
    public function submit($request, $params)
    {
        // Mock submission
        return $this->json(['status' => 'success', 'message' => 'Thank you for your interest! We will contact you soon.']);
    }
}
