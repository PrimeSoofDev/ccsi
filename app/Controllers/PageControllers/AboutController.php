<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;

class AboutController extends BaseController
{
    /**
     * Display the About Us page
     */
    public function index($request, $params)
    {
        return $this->view('pages/about', [
            'title' => 'About Us | Crystal Care Support Initiative'
        ]);
    }
}
