<?php

namespace App\Services;

class PaymentProcessor
{
    /**
     * Process a payment
     */
    public function process(array $data)
    {
        // Mock processing
        return [
            'id' => 'TXN_' . strtoupper(bin2hex(random_bytes(6))),
            'status' => 'success',
            'amount' => $data['amount'] ?? 0,
            'currency' => $data['currency'] ?? 'XAF'
        ];
    }
}
