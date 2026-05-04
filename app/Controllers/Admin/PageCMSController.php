<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Page;
use App\Models\PageSection;

class PageCMSController extends BaseController
{
    /**
     * List all pages for editing.
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $pages = Page::query()->get();
        
        return $this->view('admin.cms.index', [
            'title' => 'Page Content Management | CCSI Admin',
            'pages' => $pages
        ]);
    }

    /**
     * Edit a specific page and its sections.
     */
    public function edit($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $page = Page::find($params['id']);
        if (!$page) {
            $this->redirect('admin/cms');
        }

        $sections = $page->sections();

        return $this->view('admin.cms.edit', [
            'title' => "Edit Page: {$page->name} | CCSI Admin",
            'page' => $page,
            'sections' => $sections
        ]);
    }

    /**
     * Update page metadata.
     */
    public function updatePage($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $page = Page::find($params['id']);
        if ($page) {
            $page->update($request->all());
            $_SESSION['flash']['success'][] = "Page settings updated.";
        }

        return $this->redirect("admin/cms/{$params['id']}/edit");
    }

    /**
     * Add a new section to a page.
     */
    public function addSection($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $data = $request->all();
        $data['page_id'] = $params['id'];
        $data['section_key'] = 'section_' . time();

        PageSection::create($data);

        $_SESSION['flash']['success'][] = "New section added to page.";
        return $this->redirect("admin/cms/{$params['id']}/edit");
    }

    /**
     * Update a specific section.
     */
    public function updateSection($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $section = PageSection::find($params['section_id']);
        if ($section) {
            $data = $request->all();

            // Handle file uploads
            if ($request->hasFile('image')) {
                $data['image_url'] = $this->uploadFile($request->file('image'), 'cms/images');
            }
            if ($request->hasFile('video')) {
                $data['video_url'] = $this->uploadFile($request->file('video'), 'cms/videos');
            }

            $section->update($data);
            $_SESSION['flash']['success'][] = "Section updated successfully.";
        }

        return $this->redirect("admin/cms/{$params['id']}/edit");
    }

    /**
     * Delete a section.
     */
    public function deleteSection($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $section = PageSection::find($params['section_id']);
        if ($section) {
            $section->delete();
            $_SESSION['flash']['success'][] = "Section deleted.";
        }

        return $this->redirect("admin/cms/{$params['id']}/edit");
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
