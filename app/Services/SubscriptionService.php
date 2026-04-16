<?php

namespace App\Services;

use App\Services\PaymentProcessor;

/**
 * Subscription management service
 *
 * Handles recurring subscription billing and management.
 */
class SubscriptionService
{
    private $paymentProcessor;

    public function __construct(PaymentProcessor $paymentProcessor)
    {
        $this->paymentProcessor = $paymentProcessor;
    }

    /**
     * Charge a subscription payment
     *
     * This method demonstrates another internal dependency on PaymentProcessor.
     * This is the second call site that needs updating during migration.
     *
     * @param array $subscriptionData Subscription details
     * @return array Charge result
     */
    public function chargeSubscription(array $subscriptionData): array
    {
        // Validate subscription is active
        if ($subscriptionData['status'] !== 'active') {
            return [
                'success' => false,
                'error' => 'Subscription is not active'
            ];
        }

        // Internal call to PaymentProcessor - EXTRACTION POINT
        // Line 67: Second call site that needs updating during migration
        $paymentResult = $this->paymentProcessor->processPayment([
            'amount' => $subscriptionData['monthly_fee'],
            'card' => $subscriptionData['payment_method'],
            'customer_email' => $subscriptionData['customer_email']
        ]);

        if (!$paymentResult['success']) {
            // Mark subscription as payment_failed
            return [
                'success' => false,
                'subscription_id' => $subscriptionData['id'],
                'error' => 'Payment failed',
                'details' => $paymentResult
            ];
        }

        return [
            'success' => true,
            'subscription_id' => $subscriptionData['id'],
            'payment' => $paymentResult,
            'next_billing_date' => strtotime('+1 month')
        ];
    }

    /**
     * Cancel subscription and process prorated refund
     *
     * @param string $subscriptionId Subscription ID
     * @param int $daysRemaining Days remaining in billing period
     * @return array Cancellation result
     */
    public function cancelSubscription(string $subscriptionId, int $daysRemaining): array
    {
        // Calculate prorated refund
        $monthlyFee = 29.99;
        $refundAmount = ($monthlyFee / 30) * $daysRemaining;

        if ($refundAmount > 0) {
            // Internal call to PaymentProcessor for refund
            $refundResult = $this->paymentProcessor->refund(
                'txn_sub_' . $subscriptionId,
                $refundAmount
            );

            return [
                'success' => true,
                'subscription_id' => $subscriptionId,
                'status' => 'cancelled',
                'refund' => $refundResult
            ];
        }

        return [
            'success' => true,
            'subscription_id' => $subscriptionId,
            'status' => 'cancelled',
            'refund' => null
        ];
    }
}
