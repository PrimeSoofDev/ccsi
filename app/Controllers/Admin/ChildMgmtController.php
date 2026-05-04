<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Child;

class ChildMgmtController extends BaseController
{
    /**
     * Display a listing of the children.
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $children = Child::query()->orderBy('created_at', 'DESC')->get();
        
        return $this->view('admin.children.index', [
            'title' => 'Case Manager | CCSI Admin',
            'children' => $children
        ]);
    }

    /**
     * Display details for a specific child case.
     */
    public function cases($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        // Implementation for child cases
    }

    /**
     * Store a new case for a child.
     */
    public function storeCase($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        // Implementation for storing cases
    }
}
