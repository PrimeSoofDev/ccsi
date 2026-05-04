<?php

namespace App\Controllers\DashboardControllers;

use App\Core\BaseController;

class DonorDashboardController extends BaseController
{
    /**
     * Show donor dashboard
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $user = auth()->user();

        // 1. Fetch total donations
        $donations = \App\Models\Donation::where('donor_id', '=', $user->id)
            ->where('status', '=', 'completed')
            ->get();
        $total_impact = array_reduce($donations, fn($sum, $d) => $sum + $d->amount, 0);

        // 2. Fetch volunteer hours
        // In a real app, query volunteer_hours table. Mocking for now as it's a donor dashboard.
        $volunteer_hours = 45; 

        // 3. Fetch event registrations
        $registrations = \App\Models\EventRegistration::where('user_id', '=', $user->id)
            ->get();
        
        $registered_events = [];
        foreach ($registrations as $reg) {
            $event = \App\Models\Event::find($reg->event_id);
            if ($event) {
                $registered_events[] = [
                    'name' => $event->name,
                    'date' => $event->start_date,
                    'status' => $reg->status,
                    'id' => $event->id
                ];
            }
        }

        // 4. Combined Activity Feed (Sorted by date)
        $activity = [];
        foreach ($donations as $d) {
            $activity[] = [
                'type' => 'donation',
                'title' => '₦' . number_format($d->amount) . ' Donation',
                'subtitle' => 'Assigned to General Fund', // In real app, check campaign
                'date' => $d->created_at,
                'status' => 'Verified'
            ];
        }
        foreach ($registered_events as $e) {
            $activity[] = [
                'type' => 'event',
                'title' => 'Booked: ' . $e['name'],
                'subtitle' => 'Community Event',
                'date' => $e['date'],
                'status' => ucfirst($e['status'])
            ];
        }
        
        // Sort activity by date desc
        usort($activity, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

        return $this->view('dashboard.donor', [
            'title' => 'My Impact | Donor Dashboard',
            'user' => $user,
            'total_impact' => $total_impact,
            'volunteer_hours' => $volunteer_hours,
            'children_reached' => floor($total_impact / 20000), // Dynamic estimate: 1 child per 20k
            'activity' => array_slice($activity, 0, 5),
            'upcoming_event' => $registered_events[0] ?? null
        ]);
    }
}
