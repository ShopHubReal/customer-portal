<?php

namespace App\Services;

use GuzzleHttp\Client;

/**
 * Payment processing service - HTTP Adapter
 *
 * This service has been migrated to a Node.js microservice.
 * This adapter forwards requests to the payment-service microservice.
 *
 * Migration: PaymentProcessor extracted to payment-service (Node.js)
 * PR: Migrate payment processing to independent microservice
 */
class PaymentProcessor
{
    private $httpClient;
    private $paymentServiceUrl;

    public function __construct()
    {
        $this->httpClient = new Client([
            'timeout' => 10,
            'connect_timeout' => 5,
        ]);
        $this->paymentServiceUrl = env('PAYMENT_SERVICE_URL', 'http://payment-service:8005');
    }

    /**
     * Process a payment transaction via payment-service
     *
     * @param array $paymentData Payment details (amount, card, etc.)
     * @return array Transaction result
     */
    public function processPayment(array $paymentData): array
    {
        try {
            $response = $this->httpClient->post(
                $this->paymentServiceUrl . '/api/payments/charge',
                [
                    'json' => [
                        'amount' => $paymentData['amount'],
                        'card' => $paymentData['card'],
                        'customer_email' => $paymentData['customer_email']
                    ]
                ]
            );

            $result = json_decode($response->getBody(), true);

            return [
                'success' => true,
                'transaction_id' => $result['payment_id'],
                'amount' => $result['amount'],
                'timestamp' => time()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Payment service unavailable',
                'details' => $e->getMessage()
            ];
        }
    }

    /**
     * Validate credit card details via payment-service
     *
     * @param array $card Card details (number, cvv, expiry)
     * @return array Validation result
     */
    public function validateCard(array $card): array
    {
        try {
            $response = $this->httpClient->post(
                $this->paymentServiceUrl . '/api/payments/validate',
                ['json' => ['card' => $card]]
            );

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'valid' => false,
                'error' => 'Validation service unavailable'
            ];
        }
    }

    /**
     * Process refund for a transaction via payment-service
     *
     * @param string $transactionId Original transaction ID
     * @param float $amount Refund amount
     * @return array Refund result
     */
    public function refund(string $transactionId, float $amount): array
    {
        try {
            $response = $this->httpClient->post(
                $this->paymentServiceUrl . '/api/payments/' . $transactionId . '/refund',
                ['json' => ['amount' => $amount]]
            );

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Refund service unavailable'
            ];
        }
    }
}
