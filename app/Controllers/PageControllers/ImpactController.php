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
        return $this->view('pages/impact', [
            'title' => 'Impact Dashboard | Crystal Care Support Initiative',
            'stats' => [
                'children_supported' => 3450,
                'funds_raised' => 12500000, // in XAF or USD? Let's say XAF
                'communities' => 52,
                'verified_ngos' => 24
            ]
        ]);
    }
}
