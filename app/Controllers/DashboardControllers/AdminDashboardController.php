<?php

namespace App\Controllers\DashboardControllers;

use App\Core\BaseController;

class AdminDashboardController extends BaseController
{
    /**
     * Show admin dashboard
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $data = $this->getDashboardData();
        
        return $this->view('dashboard.admin', array_merge([
            'title' => 'System Control | Admin Dashboard'
        ], $data));
    }

    /**
     * API endpoint for real-time dashboard stats
     */
    public function apiStats($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $data = $this->getDashboardData();
        
        // Convert objects to arrays for JSON response
        $data['recent_donations'] = array_map(function($d) { return $d->toArray(); }, $data['recent_donations']);
        $data['recent_users'] = array_map(function($u) { return $u->toArray(); }, $data['recent_users']);
        
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Centralized method to fetch all dashboard metrics
     */
    private function getDashboardData()
    {
        // 1. Fetch Global Stats
        $totalDonations = (float) \App\Models\Donation::query()->where('status', '=', 'completed')->sum('amount');
        $totalDonors = \App\Models\User::query()->where('role', '=', 'donor')->count();
        $totalEvents = \App\Models\Event::query()->count();
        $totalChildren = \App\Models\Child::query()->count();

        // 2. Month-over-Month Growth Calculation
        $thisMonthStart = date('Y-m-01 00:00:00');
        $lastMonthStart = date('Y-m-01 00:00:00', strtotime('-1 month'));
        $lastMonthEnd = date('Y-m-t 23:59:59', strtotime('-1 month'));

        // Revenue Growth
        $thisMonthRev = (float) \App\Models\Donation::query()->where('status', '=', 'completed')->where('created_at', '>=', $thisMonthStart)->sum('amount');
        $lastMonthRev = (float) \App\Models\Donation::query()->where('status', '=', 'completed')->where('created_at', '>=', $lastMonthStart)->where('created_at', '<=', $lastMonthEnd)->sum('amount');
        $revGrowth = $lastMonthRev > 0 ? (($thisMonthRev - $lastMonthRev) / $lastMonthRev) * 100 : ($thisMonthRev > 0 ? 100 : 0);

        // Donor Growth
        $thisMonthDonors = \App\Models\User::query()->where('role', '=', 'donor')->where('created_at', '>=', $thisMonthStart)->count();
        $lastMonthDonors = \App\Models\User::query()->where('role', '=', 'donor')->where('created_at', '>=', $lastMonthStart)->where('created_at', '<=', $lastMonthEnd)->count();
        $donorGrowth = $lastMonthDonors > 0 ? (($thisMonthDonors - $lastMonthDonors) / $lastMonthDonors) * 100 : ($thisMonthDonors > 0 ? 100 : 0);

        // 3. Chart Data: Last 7 Months Revenue
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $monthStart = date('Y-m-01 00:00:00', strtotime("-$i month"));
            $monthEnd = date('Y-m-t 23:59:59', strtotime("-$i month"));
            $monthLabel = date('M', strtotime("-$i month"));
            
            $monthRev = (float) \App\Models\Donation::query()
                ->where('status', '=', 'completed')
                ->where('created_at', '>=', $monthStart)
                ->where('created_at', '<=', $monthEnd)
                ->sum('amount');
                
            $chartLabels[] = $monthLabel;
            $chartData[] = $monthRev;
        }

        // 4. Donation Sources
        $oneTime = \App\Models\Donation::query()->where('status', '=', 'completed')->where('donation_type', '=', 'one-time')->count();
        $recurring = \App\Models\Donation::query()->where('status', '=', 'completed')->where('donation_type', '=', 'recurring')->count();
        $eventsDonation = 5;

        // 5. Fetch Recent Activities
        $recentDonations = \App\Models\Donation::query()->orderBy('created_at', 'DESC')->limit(5)->get();
        $recentUsers = \App\Models\User::query()->orderBy('created_at', 'DESC')->limit(5)->get();

        return [
            'stats' => [
                'donations' => $totalDonations,
                'donors' => $totalDonors,
                'events' => $totalEvents,
                'children' => $totalChildren,
                'growth' => [
                    'revenue' => number_format($revGrowth, 1),
                    'donors' => number_format($donorGrowth, 1),
                ]
            ],
            'chart' => [
                'labels' => json_encode($chartLabels),
                'revenue' => json_encode($chartData),
                'sources' => json_encode([$oneTime, $recurring, $eventsDonation])
            ],
            'recent_donations' => $recentDonations,
            'recent_users' => $recentUsers
        ];
    }
}
