<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;

class AuditController extends BaseController
{
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $db = \App\Core\Application::getInstance()->container()->get('db')->getPdo();
        $stmt = $db->query("
            SELECT al.*, u.first_name, u.last_name 
            FROM activity_logs al
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.created_at DESC
            LIMIT 100
        ");
        $logs = $stmt->fetchAll(\PDO::FETCH_OBJ);
        
        return $this->view('admin.audit.index', [
            'title' => 'Security Audit | CCSI Admin',
            'logs' => $logs
        ]);
    }
}
