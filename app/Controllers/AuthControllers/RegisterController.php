<?php

namespace App\Controllers\AuthControllers;

use App\Core\BaseController;

class RegisterController extends BaseController
{
    /**
     * Show registration form
     */
    public function show($request, $params)
    {
        return $this->view('auth.register', [
            'title' => 'Join CCSI | Sign Up'
        ]);
    }

    /**
     * Handle registration submission
     */
    public function store($request, $params)
    {
        $data = $request->getBody();
        
        if (empty($data['email']) || empty($data['password'])) {
            return $this->redirect('register', ['error' => 'Please fill in all fields']);
        }

        // Mock registration
        return $this->redirect('dashboard/donor');
    }
}
