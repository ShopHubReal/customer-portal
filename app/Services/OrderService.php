<?php

namespace App\Services;

use App\Services\PaymentProcessor;
use GuzzleHttp\Client;

/**
 * Order management service
 *
 * Handles order creation, completion, and tracking.
 */
class OrderService
{
    private $paymentProcessor;
    private $httpClient;

    public function __construct(PaymentProcessor $paymentProcessor)
    {
        $this->paymentProcessor = $paymentProcessor;
        $this->httpClient = new Client();
    }

    /**
     * Complete an order with payment processing
     *
     * This method demonstrates internal dependency on PaymentProcessor.
     * When extracting payment logic to a microservice, this call site
     * needs to be updated to make an HTTP request instead.
     *
     * @param array $orderData Order details
     * @return array Order completion result
     */
    public function completeOrder(array $orderData): array
    {
        // Internal call to PaymentProcessor - EXTRACTION POINT
        // Line 45: This is one of the call sites that needs updating during migration
        $paymentResult = $this->paymentProcessor->processPayment([
            'amount' => $orderData['total'],
            'card' => $orderData['payment']['card'],
            'customer_email' => $orderData['customer']['email']
        ]);

        if (!$paymentResult['success']) {
            return [
                'success' => false,
                'error' => 'Payment failed',
                'details' => $paymentResult
            ];
        }

        // Create order record
        $order = [
            'order_id' => uniqid('ord_'),
            'customer_id' => $orderData['customer']['id'],
            'items' => $orderData['items'],
            'total' => $orderData['total'],
            'payment_transaction_id' => $paymentResult['transaction_id'],
            'status' => 'completed',
            'created_at' => time()
        ];

        return [
            'success' => true,
            'order' => $order,
            'payment' => $paymentResult
        ];
    }

    /**
     * Cancel an order and process refund
     *
     * @param string $orderId Order ID to cancel
     * @return array Cancellation result
     */
    public function cancelOrder(string $orderId): array
    {
        // Fetch order (mock)
        $order = [
            'order_id' => $orderId,
            'total' => 99.99,
            'payment_transaction_id' => 'txn_12345'
        ];

        // Internal call to PaymentProcessor for refund
        $refundResult = $this->paymentProcessor->refund(
            $order['payment_transaction_id'],
            $order['total']
        );

        return [
            'success' => true,
            'order_id' => $orderId,
            'refund' => $refundResult
        ];
    }
}
