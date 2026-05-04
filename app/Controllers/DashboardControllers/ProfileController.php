<?php

namespace App\Controllers\DashboardControllers;

use App\Core\BaseController;
use App\Models\User;

class ProfileController extends BaseController
{
    /**
     * Show profile edit form
     */
    public function edit($request, $params)
    {
        $this->requireAuth();
        $user = auth()->user();

        return $this->view('dashboard.profile.edit', [
            'title' => 'Edit Profile | CCSI',
            'user' => $user
        ]);
    }

    /**
     * Update profile
     */
    public function update($request, $params)
    {
        $this->requireAuth();
        $user = auth()->user();
        $data = $request->all();

        // Validation (Basic)
        if (empty($data['first_name']) || empty($data['last_name'])) {
            $this->flash('error', 'First and last name are required.');
            return $this->redirect('profile/edit');
        }

        // Handle Avatar Upload
        if (!empty($_FILES['avatar']['name'])) {
            $file = $_FILES['avatar'];
            
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $this->flash('error', 'Upload error: Code ' . $file['error']);
                return $this->redirect('profile/edit');
            }

            $allowed = ['image/jpeg', 'image/png', 'image/webp'];
            
            if (!in_array($file['type'], $allowed)) {
                $this->flash('error', 'Invalid file type. Please upload a JPG, PNG or WEBP image.');
                return $this->redirect('profile/edit');
            }

            $uploadDir = BASE_PATH . '/public/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = 'avatar_' . $user->id . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
            $targetPath = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $data['avatar_url'] = '/public/uploads/avatars/' . $filename;
                
                // Double check if file exists on disk
                if (file_exists($targetPath)) {
                    $this->flash('success', 'Image uploaded and verified on disk.');
                } else {
                    $this->flash('error', 'Image moved but not found on disk. Server error.');
                }
            } else {
                $this->flash('error', 'Failed to save uploaded image. Check folder permissions. Target: ' . $targetPath);
            }
        }

        try {
            $user->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'] ?? $user->phone,
                'address' => $data['address'] ?? $user->address,
                'avatar_url' => $data['avatar_url'] ?? $user->avatar_url,
            ]);

            // Update session name
            $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
            if (isset($data['avatar_url'])) {
                $_SESSION['user_avatar'] = $data['avatar_url'];
            }

            $this->flash('success', 'Profile updated successfully!');
            return $this->redirect('profile/edit');
        } catch (\Exception $e) {
            $this->flash('error', 'Failed to update profile: ' . $e->getMessage());
            return $this->redirect('profile/edit');
        }
    }
}
