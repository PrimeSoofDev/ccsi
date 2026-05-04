<?php

namespace App\Controllers\DashboardControllers;

use App\Core\BaseController;
use App\Models\User;

class SettingsController extends BaseController
{
    /**
     * Show account settings
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $user = auth()->user();

        return $this->view('dashboard.settings.index', [
            'title' => 'Account Settings | CCSI',
            'user' => $user
        ]);
    }

    /**
     * Update security settings (password)
     */
    public function updatePassword($request, $params)
    {
        $this->requireAuth();
        $user = auth()->user();
        $data = $request->all();

        if (empty($data['current_password']) || empty($data['new_password'])) {
            $this->flash('error', 'Please provide both current and new passwords.');
            return $this->redirect('settings');
        }

        // Verify current password
        if (!password_verify($data['current_password'], $user->password_hash)) {
            $this->flash('error', 'Current password is incorrect.');
            return $this->redirect('settings');
        }

        try {
            $user->update([
                'password_hash' => password_hash($data['new_password'], PASSWORD_DEFAULT)
            ]);

            $this->flash('success', 'Password updated successfully!');
            return $this->redirect('settings');
        } catch (\Exception $e) {
            $this->flash('error', 'Failed to update password: ' . $e->getMessage());
            return $this->redirect('settings');
        }
    }
}
