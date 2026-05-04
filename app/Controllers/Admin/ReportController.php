<?php

namespace App\Controllers\Admin;

use App\Core\BaseController;
use App\Models\Donation;

class ReportController extends BaseController
{
    /**
     * Display a listing of reports and donations.
     */
    public function index($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');
        
        $donations = Donation::query()->orderBy('created_at', 'DESC')->get();
        
        return $this->view('admin.reports.index', [
            'title' => 'Financial Reports | CCSI Admin',
            'donations' => $donations
        ]);
    }

    /**
     * Export donations to CSV.
     */
    public function export($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $donations = Donation::query()->orderBy('created_at', 'DESC')->get();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="ccsi_donations_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        
        // CSV Header
        fputcsv($output, ['TXN ID', 'Donor', 'Amount', 'Currency', 'Type', 'Status', 'Date']);

        foreach ($donations as $donation) {
            $donor = $donation->donor();
            $donorName = $donation->is_anonymous ? 'Anonymous' : ($donor ? $donor->first_name . ' ' . $donor->last_name : 'Guest');
            
            fputcsv($output, [
                $donation->transaction_id ?? 'TXN-' . str_pad($donation->id, 5, '0', STR_PAD_LEFT),
                $donorName,
                $donation->amount,
                $donation->currency ?? 'NGN',
                $donation->donation_type ?? 'one-time',
                $donation->status,
                $donation->created_at
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * API: Get detailed information about a single donation.
     */
    public function apiDetail($request, $params)
    {
        $this->requireAuth();
        $this->authorize('admin');

        $donation = Donation::find($params['id']);
        if (!$donation) {
            header('Content-Type: application/json');
            http_response_code(404);
            echo json_encode(['error' => 'Donation not found']);
            exit;
        }

        $donor = $donation->donor();
        $data = $donation->toArray();
        $data['donor_name'] = $donation->is_anonymous ? 'Anonymous' : ($donor ? $donor->first_name . ' ' . $donor->last_name : 'Guest');
        $data['donor_email'] = ($donor && !$donation->is_anonymous) ? $donor->email : 'N/A';
        $data['donor_phone'] = ($donor && !$donation->is_anonymous) ? ($donor->phone ?? 'N/A') : 'N/A';
        $data['formatted_amount'] = ($donation->currency ?? 'NGN') . ' ' . number_format($donation->amount, 2);
        $data['formatted_date'] = date('M d, Y H:i:s', strtotime($donation->created_at));

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
