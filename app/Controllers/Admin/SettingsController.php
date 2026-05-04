<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;

class SettingsController extends BaseController
{
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        return $this->view('admin.settings.index', [
            'title' => 'System Settings | CCSI Admin'
        ]);
    }

    public function update($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        // Handle settings update
    }
}
