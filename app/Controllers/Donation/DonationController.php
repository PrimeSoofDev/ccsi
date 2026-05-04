<?php

namespace App\Controllers\Donation;

use App\Core\BaseController;
use App\Models\Donation;
use App\Services\DonationService;
use App\Services\PaymentProcessor;

/**
 * Donation Controller
 * 
 * Handles donation processing, receipts, and history
 */
class DonationController extends BaseController
{
    private DonationService $donationService;
    private PaymentProcessor $paymentProcessor;

    public function __construct(DonationService $donationService, PaymentProcessor $paymentProcessor)
    {
        $this->donationService = $donationService;
        $this->paymentProcessor = $paymentProcessor;
    }

    /**
     * Show donation form
     */
    public function index($request, $params)
    {
        return $this->view('donation.donate-form', [
            'currencies' => config('payment.currencies'),
            'default_currency' => config('payment.default_currency', 'NGN'),
        ]);
    }

    /**
     * Process donation checkout
     */
    public function checkout($request, $params)
    {
        $data = $request->all();

        // Validate donation data
        $validator = validator([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|in:USD,EUR,GBP,INR',
            'donation_type' => 'required|in:one-time,recurring',
            'payment_method' => 'required',
        ], $data);

        if (!$validator->passes()) {
            return $this->redirect('/donate?error=validation');
        }

        // Create donation record
        $donation = Donation::create([
            'tenant_id' => auth()->tenant()->id,
            'donor_id' => auth()->check() ? auth()->user()->id : null,
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'donation_type' => $data['donation_type'],
            'status' => 'pending',
            'payment_method' => $data['payment_method'],
            'is_anonymous' => $data['is_anonymous'] ?? false,
        ]);

        // Process payment
        try {
            $transaction = $this->paymentProcessor->process([
                'donation_id' => $donation->id,
                'amount' => $data['amount'],
                'currency' => $data['currency'],
                'method' => $data['payment_method'],
            ]);

            $donation->update([
                'status' => 'completed',
                'transaction_id' => $transaction['id'],
            ]);

            return $this->redirect("/donation/{$donation->id}/success");
        } catch (\Exception $e) {
            $donation->update(['status' => 'failed']);
            return $this->redirect('/donate?error=payment');
        }
    }

    /**
     * Show donation success
     */
    public function success($request, $params)
    {
        $donation = Donation::findOrFail($params['id']);
        
        // Check authorization
        if (!auth()->user()->can('donation:read') && $donation->donor_id !== auth()->user()->id) {
            abort(403);
        }

        return $this->view('donation.success', [
            'donation' => $donation,
            'receipt' => $donation->getReceipt(),
        ]);
    }

    /**
     * Show donor dashboard
     */
    public function dashboard($request, $params)
    {
        $this->requireAuth();

        $donations = Donation::where('donor_id', '=', auth()->user()->id)
                            ->where('status', '=', 'completed')
                            ->all();

        return $this->view('donation.donor-history', [
            'donations' => $donations,
            'total_donated' => array_sum(array_map(fn($d) => $d->amount, $donations)),
        ]);
    }

    /**
     * Download receipt
     */
    public function receipt($request, $params)
    {
        $donation = Donation::findOrFail($params['id']);
        
        // Check authorization
        if ($donation->donor_id !== auth()->user()->id && !auth()->user()->can('donation:read')) {
            abort(403);
        }

        $receipt = $donation->getReceipt();

        return $this->view('donation.receipt-pdf', [
            'donation' => $donation,
            'receipt' => $receipt,
        ]);
    }
}
