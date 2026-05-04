<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Volunteer;
use App\Models\User;

class VolunteerMgmtController extends BaseController
{
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $db = \App\Core\Application::getInstance()->container()->get('db')->getPdo();
        $stmt = $db->query("
            SELECT v.*, u.first_name, u.last_name, u.email as user_email, u.status as user_status
            FROM volunteers v
            JOIN users u ON v.user_id = u.id
            WHERE v.deleted_at IS NULL
            ORDER BY v.created_at DESC
        ");
        $volunteers = $stmt->fetchAll(\PDO::FETCH_OBJ);
        
        return $this->view('admin.volunteers.index', [
            'title' => 'Volunteer Management | CCSI Admin',
            'volunteers' => $volunteers
        ]);
    }

    /**
     * View volunteer details.
     */
    public function show($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $db = \App\Core\Application::getInstance()->container()->get('db')->getPdo();
        $stmt = $db->prepare("
            SELECT v.*, u.first_name, u.last_name, u.email as user_email, u.phone, u.status as user_status
            FROM volunteers v
            JOIN users u ON v.user_id = u.id
            WHERE v.id = ? AND v.deleted_at IS NULL
        ");
        $stmt->execute([$params['id']]);
        $volunteer = $stmt->fetch(\PDO::FETCH_OBJ);

        if (!$volunteer) {
            return $this->redirect('admin/volunteers');
        }

        return $this->view('admin.volunteers.show', [
            'title' => 'Volunteer Profile | CCSI Admin',
            'volunteer' => $volunteer
        ]);
    }

    /**
     * Delete a volunteer record.
     */
    public function destroy($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $volunteer = Volunteer::find($params['id']);
        if ($volunteer) {
            $volunteer->delete();
            $_SESSION['flash']['success'][] = "Volunteer record removed successfully.";
        }

        return $this->redirect('admin/volunteers');
    }

    /**
     * Ban a volunteer.
     */
    public function ban($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $volunteer = Volunteer::find($params['id']);
        if ($volunteer) {
            $volunteer->update(['status' => 'suspended']);
            
            // Also ban the underlying user
            $user = User::find($volunteer->user_id);
            if ($user) {
                $user->update(['status' => 'banned']);
            }
            
            $_SESSION['flash']['success'][] = "Volunteer has been banned and account suspended.";
        }

        return $this->redirect('admin/volunteers');
    }
}
