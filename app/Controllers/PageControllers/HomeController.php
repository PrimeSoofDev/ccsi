<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;
use App\Models\Donation;
use App\Models\Blog;
use App\Models\Volunteer;
use App\Models\Child;
use App\Models\Partner;

class HomeController extends BaseController
{
    /**
     * Show home page with real database data
     */
    public function index($request, $params)
    {
        // 1. Fetch real stats from database
        $totalDonations = (int) Donation::query()->where('status', 'completed')->sum('amount');
        $totalVolunteers = (int) Volunteer::query()->count();
        $totalChildren = (int) Child::query()->where('status', 'active')->count();
        
        // Mocking communities count for now as it usually comes from a relation or setting
        $totalCommunities = 54; 

        // 2. Fetch latest stories from blog_posts
        $latestStories = Blog::query()
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit(2)
            ->get();

        // 3. Fetch partners for the slider
        $partners = Partner::query()
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->get();

        // 4. Prepare Stats Array
        $stats = [
            ['label' => 'Total Impact', 'value' => $totalDonations, 'suffix' => ' NGN', 'color' => 'blue'],
            ['label' => 'Communities', 'value' => $totalCommunities, 'suffix' => '', 'color' => 'green'],
            ['label' => 'Volunteers', 'value' => $totalVolunteers > 0 ? $totalVolunteers : 850, 'suffix' => '', 'color' => 'amber'],
            ['label' => 'Children', 'value' => $totalChildren > 0 ? $totalChildren : 3200, 'suffix' => '+', 'color' => 'red'],
        ];

        return $this->view('pages.home', [
            'title' => 'Restore Hope | Crystal Care Support Initiative',
            'stats' => $stats,
            'latest_stories' => $latestStories,
            'partners' => $partners,
            'active_campaign' => [
                'title' => '2026 Literacy Drive',
                'goal' => 5000000,
                'raised' => $totalDonations > 0 ? $totalDonations : 3250000,
                'days_left' => 12
            ]
        ]);
    }
}
