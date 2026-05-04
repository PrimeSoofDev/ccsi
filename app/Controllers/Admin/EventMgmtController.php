<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Event;

class EventMgmtController extends BaseController
{
    /**
     * Display a listing of events.
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $events = Event::query()->orderBy('start_date', 'DESC')->get();
        
        return $this->view('admin.events.index', [
            'title' => 'Manage Events | CCSI Admin',
            'events' => $events
        ]);
    }

    /**
     * Show the form for creating a new event.
     */
    public function create($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        return $this->view('admin.events.create', [
            'title' => 'Create Event | CCSI Admin'
        ]);
    }

    /**
     * Store a newly created event.
     */
    public function store($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $data = $request->all();
        
        // Handle file uploads
        if ($request->hasFile('featured_image')) {
            $data['featured_image_url'] = $this->uploadFile($request->file('featured_image'), 'events/images');
        }

        if ($request->hasFile('video')) {
            $data['video_url'] = $this->uploadFile($request->file('video'), 'events/videos');
        }

        // Generate slug from name
        $data['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['name'])));
        $data['tenant_id'] = $_SESSION['tenant_id'] ?? 1;

        Event::create($data);

        $_SESSION['flash']['success'][] = "Event created successfully!";
        return $this->redirect('admin/events');
    }

    /**
     * Show the form for editing an event.
     */
    public function edit($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $event = Event::find($params['id']);
        if (!$event) {
            return $this->redirect('admin/events');
        }

        return $this->view('admin.events.edit', [
            'title' => 'Edit Event | CCSI Admin',
            'event' => $event
        ]);
    }

    /**
     * Update an event.
     */
    public function update($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $event = Event::find($params['id']);
        if (!$event) {
            return $this->redirect('admin/events');
        }

        $data = $request->all();

        // Handle file uploads
        if ($request->hasFile('featured_image')) {
            $data['featured_image_url'] = $this->uploadFile($request->file('featured_image'), 'events/images');
        }

        if ($request->hasFile('video')) {
            $data['video_url'] = $this->uploadFile($request->file('video'), 'events/videos');
        }

        $event->update($data);

        $_SESSION['flash']['success'][] = "Event updated successfully!";
        return $this->redirect('admin/events');
    }

    /**
     * Delete an event.
     */
    public function destroy($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $event = Event::find($params['id']);
        if ($event) {
            $event->delete();
            $_SESSION['flash']['success'][] = "Event deleted permanently.";
        }

        return $this->redirect('admin/events');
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
