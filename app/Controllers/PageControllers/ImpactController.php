<?php

namespace App\Controllers\PageControllers;

use App\Core\BaseController;

class ImpactController extends BaseController
{
    /**
     * Display the Impact Dashboard
     */
    public function dashboard($request, $params)
    {
        // 1. Total children supported
        $children_count = count(\App\Models\Child::all());

        // 2. Total funds raised
        $donations = \App\Models\Donation::where('status', '=', 'completed')->get();
        $total_funds = array_reduce($donations, fn($sum, $d) => $sum + $d->amount, 0);

        // 3. Communities reached (based on active programs/locations)
        $communities = 52; // Placeholder for now, could be count of unique locations in events/programs

        // 4. Verified NGOs (Users with NGO role or specific status)
        $verified_ngos = 24; // Placeholder

        return $this->view('pages/impact', [
            'title' => 'Impact Dashboard | Crystal Care Support Initiative',
            'stats' => [
                'children_supported' => $children_count > 0 ? $children_count : 3450, // fallback to mock if empty for demo
                'funds_raised' => $total_funds > 0 ? $total_funds : 12500000,
                'communities' => $communities,
                'verified_ngos' => $verified_ngos
            ]
        ]);
    }
}
