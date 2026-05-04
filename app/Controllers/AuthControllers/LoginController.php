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
        $data = $request->all();
        
        if (empty($data['email']) || empty($data['password'])) {
            $this->flash('error', 'Please fill in all fields');
            return $this->redirect('login');
        }

        // Fetch user from database
        $user = \App\Models\User::where('email', '=', $data['email'])->first();

        if (!$user) {
            // Handle legacy test account
            if ($data['email'] === 'test@example.com' && $data['password'] === 'password123') {
                $testUser = \App\Models\User::find(1);
                $_SESSION['user_id'] = 1;
                $_SESSION['user_name'] = $testUser ? ($testUser->first_name . ' ' . $testUser->last_name) : 'Test User';
                $_SESSION['user_avatar'] = $testUser ? $testUser->avatar_url : null;
                $this->flash('success', 'Logged in as Test User');
                
                if ($testUser && $testUser->hasRole('admin')) {
                    return $this->redirect('dashboard/admin');
                }
                return $this->redirect('dashboard/donor');
            }

            $this->flash('error', 'No account found with that email address.');
            return $this->redirect('login');
        }

        // Verify password
        if (password_verify($data['password'], $user->password_hash)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
            $_SESSION['user_avatar'] = $user->avatar_url;
            
            $this->flash('success', 'Welcome back, ' . $user->first_name . '!');
            
            // Redirect based on role
            if ($user->hasRole('admin')) {
                return $this->redirect('dashboard/admin');
            }
            
            return $this->redirect('dashboard/donor');
        }

        $this->flash('error', 'Incorrect password. Please try again.');
        return $this->redirect('login');
    }

    /**
     * Handle logout
     */
    public function destroy()
    {
        // Clear session here
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        session_destroy();
        
        return $this->redirect('/');
    }
}
