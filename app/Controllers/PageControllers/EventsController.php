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
            ->where('status', '!=', 'cancelled')
            ->where('start_date', '>=', date('Y-m-d H:i:s'))
            ->orderBy('start_date', 'ASC')
            ->limit(10)
            ->get();

        // 2. Separate featured event (the soonest one)
        $featured = $events[0] ?? null;
        
        // 3. The rest are upcoming
        $upcoming = array_slice($events, 1);

        // 3. Get user registrations if logged in
        $userRegistrations = [];
        if (auth()->check()) {
            $registrations = \App\Models\EventRegistration::where('user_id', '=', auth()->user()->id)->get();
            $userRegistrations = array_map(fn($reg) => $reg->event_id, $registrations);
        }
        
        return $this->view('pages.events', [
            'title' => 'Events & Campaigns | CCSI',
            'featured_event' => $featured,
            'upcoming' => $upcoming,
            'user_registrations' => $userRegistrations
        ]);
    }

    /**
     * Handle event registration
     */
    public function register($request, $params)
    {
        $eventId = $params['id'];
        $user = auth()->user();

        if (!$user) {
            return $this->json(['status' => 'error', 'message' => 'You must be logged in to register.'], 401);
        }

        $event = Event::find($eventId);
        if (!$event) {
            return $this->json(['status' => 'error', 'message' => 'Event not found.'], 404);
        }

        // Check if already registered
        $existing = \App\Models\EventRegistration::where('event_id', '=', $eventId)
            ->where('user_id', '=', $user->id)
            ->first();

        if ($existing) {
            return $this->json(['status' => 'error', 'message' => 'You are already registered for this event.']);
        }

        // Create registration
        \App\Models\EventRegistration::create([
            'event_id' => $eventId,
            'user_id' => $user->id,
            'status' => 'registered',
            'registered_at' => date('Y-m-d H:i:s')
        ]);

        // Increment event registrations_count
        $event->registrations_count = ($event->registrations_count ?? 0) + 1;
        $event->save();

        return $this->json([
            'status' => 'success', 
            'message' => 'Registration successful! We have reserved your spot.'
        ]);
    }

    /**
     * Show single event details
     */
    public function show($request, $params)
    {
        $event = Event::where('slug', '=', $params['slug'])->first();

        if (!$event) {
            return $this->view('errors.404', ['title' => 'Event Not Found']);
        }

        return $this->view('pages.event-detail', [
            'event' => $event,
            'title' => $event->name . ' | CCSI'
        ]);
    }
}
