<?php

namespace App\Controllers\AuthControllers;

use App\Core\BaseController;

class LoginController extends BaseController
{
    /**
     * Show login form
     */
    public function show($request, $params)
    {
        return $this->view('auth.login', [
            'title' => 'Sign In | CCSI'
        ]);
    }

    /**
     * Handle login submission
     */
    public function store($request, $params)
    {
        // Mock authentication for now
        $data = $request->getBody();
        
        if (empty($data['email']) || empty($data['password'])) {
            return $this->redirect('login', ['error' => 'Please fill in all fields']);
        }

        // In a real app, verify against DB here
        // For now, redirect to donor dashboard
        return $this->redirect('dashboard/donor');
    }

    /**
     * Handle logout
     */
    public function destroy()
    {
        // Clear session here
        return $this->redirect('/');
    }
}
