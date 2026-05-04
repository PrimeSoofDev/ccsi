<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;

class ContactController extends BaseController
{
    /**
     * Display the Contact page
     */
    public function index($request, $params)
    {
        return $this->view('pages/contact', [
            'title' => 'Contact Us | Crystal Care Support Initiative'
        ]);
    }

    /**
     * Handle contact form submission
     */
    public function submit($request, $params)
    {
        // For now, just return a success message or redirect
        return $this->json(['message' => 'Your message has been sent successfully!']);
    }
}
