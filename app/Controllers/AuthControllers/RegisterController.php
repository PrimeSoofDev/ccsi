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
        $data = $request->all();
        
        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email']) || empty($data['password'])) {
            $this->flash('error', 'Please fill in all required fields');
            return $this->redirect('register');
        }

        // Check if user already exists
        $existing = \App\Models\User::where('email', '=', $data['email'])->first();
        if ($existing) {
            $this->flash('error', 'An account with this email already exists.');
            return $this->redirect('register');
        }

        // Create user in database
        try {
            $user = \App\Models\User::create([
                'tenant_id' => 1, // Default tenant
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                'is_active' => true
            ]);

            // Log the user in
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;

            $this->flash('success', 'Account created successfully! Welcome to CCSI.');
            return $this->redirect('dashboard/donor');
            
        } catch (\Exception $e) {
            $this->flash('error', 'Registration failed: ' . $e->getMessage());
            return $this->redirect('register');
        }
    }
}
