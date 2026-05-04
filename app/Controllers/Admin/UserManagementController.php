<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\User;

class UserManagementController extends BaseController
{
    /**
     * Display a listing of the users.
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $users = User::query()->orderBy('created_at', 'DESC')->get();
        
        return $this->view('admin.users.index', [
            'title' => 'Manage Users | CCSI Admin',
            'users' => $users
        ]);
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if (!$user) {
            return $this->redirect('admin/users');
        }
        
        return $this->view('admin.users.edit', [
            'title' => 'Edit User | CCSI Admin',
            'user' => $user
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if ($user) {
            $user->update($request->all());
        }
        
        return $this->redirect('admin/users');
    }

    /**
     * Block a user account (Temporary).
     */
    public function block($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if ($user) {
            $user->status = 'blocked';
            $user->is_active = 0;
            $user->save();
        }
        
        return $this->redirect('admin/users');
    }

    /**
     * Ban a user account (Permanent).
     */
    public function ban($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if ($user) {
            $user->status = 'banned';
            $user->is_active = 0;
            $user->save();
        }
        
        return $this->redirect('admin/users');
    }

    /**
     * Activate a user account.
     */
    public function activate($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if ($user) {
            $user->status = 'active';
            $user->is_active = 1;
            $user->save();
        }
        
        return $this->redirect('admin/users');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $user = User::find($params['id']);
        if ($user) {
            $user->delete();
        }
        
        return $this->redirect('admin/users');
    }
}
