<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;

class SettingsController extends BaseController
{
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $tenant = \App\Models\Tenant::query()->first();

        return $this->view('admin.settings.index', [
            'title' => 'System Settings | CCSI Admin',
            'tenant' => $tenant
        ]);
    }

    public function update($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $tenant = \App\Models\Tenant::query()->first();
        if (!$tenant) {
            return $this->redirect('admin/settings');
        }

        $data = $request->all();

        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            $data['logo_url'] = $this->uploadSystemFile($request->file('logo'), 'logo');
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            $data['favicon_url'] = $this->uploadSystemFile($request->file('favicon'), 'favicon');
        }

        $tenant->update($data);

        $_SESSION['flash']['success'][] = "System settings updated successfully.";
        return $this->redirect('admin/settings');
    }

    /**
     * Helper for system file uploads
     */
    private function uploadSystemFile($file, $prefix)
    {
        $uploadDir = BASE_PATH . '/public/uploads/system';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $prefix . '_' . time() . '.' . $extension;
        $targetPath = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return 'uploads/system/' . $filename;
        }

        return null;
    }
}
