<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\Response;
use App\Models\Partner;

class PartnerMgmtController extends BaseController
{
    /**
     * List all partners
     */
    public function index(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        $partners = Partner::query()->orderBy('sort_order', 'ASC')->get();

        return $this->view('admin.partners.index', [
            'title' => 'Manage Partners | Admin',
            'partners' => $partners
        ]);
    }

    /**
     * Show create form
     */
    public function create(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        return $this->view('admin.partners.create', [
            'title' => 'Add Partner | Admin'
        ]);
    }

    /**
     * Store new partner
     */
    public function store(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo_url'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        Partner::create($data);

        $this->flash('success', 'Partner added successfully.');
        return $this->redirect('admin/partners');
    }

    /**
     * Show edit form
     */
    public function edit(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        $partner = Partner::find($params['id']);
        if (!$partner) {
            return $this->redirect('admin/partners');
        }

        return $this->view('admin.partners.edit', [
            'title' => 'Edit Partner | Admin',
            'partner' => $partner
        ]);
    }

    /**
     * Update partner
     */
    public function update(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        $partner = Partner::find($params['id']);
        if (!$partner) {
            return $this->redirect('admin/partners');
        }

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo_url'] = $this->uploadFile($request->file('logo'), 'partners');
        }

        // Toggle active status if present
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;

        $partner->update($data);

        $this->flash('success', 'Partner updated successfully.');
        return $this->redirect('admin/partners');
    }

    /**
     * Delete partner
     */
    public function destroy(Request $request, array $params): Response
    {
        $this->requireAuth();
        $this->authorize('admin');

        $partner = Partner::find($params['id']);
        if ($partner) {
            $partner->delete();
            $this->flash('success', 'Partner removed successfully.');
        }

        return $this->redirect('admin/partners');
    }

    /**
     * Helper to handle file uploads
     */
    private function uploadFile($file, $folder)
    {
        $uploadDir = BASE_PATH . '/public/uploads/' . $folder;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return 'uploads/' . $folder . '/' . $filename;
        }

        return null;
    }
}
