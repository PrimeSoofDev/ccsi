<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;
use App\Models\Event;

class EventsController extends BaseController
{
    /**
     * Show events calendar and archive from database
     */
    public function index($request, $params)
    {
        // 1. Fetch upcoming events from DB
        $events = Event::query()
            ->where('status', 'published')
            ->where('start_date', '>=', date('Y-m-d H:i:s'))
            ->orderBy('start_date', 'ASC')
            ->get();

        // 2. Separate featured event (the soonest one)
        $featured = $events[0] ?? null;
        
        // 3. The rest are upcoming
        $upcoming = array_slice($events, 1);

        return $this->view('pages.events', [
            'title' => 'Events & Campaigns | CCSI',
            'featured_event' => $featured,
            'upcoming' => $upcoming
        ]);
    }

    /**
     * Handle event registration
     */
    public function register($request, $params)
    {
        // In a real app, save to event_registrations table
        return $this->json(['status' => 'success', 'message' => 'Registration successful! See you there.']);
    }
}
