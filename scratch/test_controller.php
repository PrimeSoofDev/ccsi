<?php

require_once 'vendor/autoload.php';

// Mock dependencies
class MockDonationService {}
class MockPaymentProcessor {}

$controller = new App\Controllers\Donation\DonationController(
    new MockDonationService(),
    new MockPaymentProcessor()
);

if (method_exists($controller, 'form')) {
    echo "Method 'form' exists!\n";
} else {
    echo "Method 'form' does NOT exist!\n";
}
