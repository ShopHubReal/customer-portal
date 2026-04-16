<?php

namespace App\Services;

use GuzzleHttp\Client;

/**
 * Payment processing service
 *
 * Handles payment transactions, card validation, and refunds.
 * This is a candidate for extraction into a dedicated microservice.
 */
class PaymentProcessor
{
    private $httpClient;
    private $notificationService;

    public function __construct()
    {
        $this->httpClient = new Client();
        $this->notificationService = env('NOTIFICATION_SERVICE_URL', 'http://notification-service');
    }

    /**
     * Process a payment transaction
     *
     * @param array $paymentData Payment details (amount, card, etc.)
     * @return array Transaction result
     */
    public function processPayment(array $paymentData): array
    {
        // Validate card
        $validation = $this->validateCard($paymentData['card']);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'error' => 'Invalid card',
                'details' => $validation
            ];
        }

        // Process payment (mock implementation)
        $transactionId = uniqid('txn_');
        $result = [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $paymentData['amount'],
            'timestamp' => time()
        ];

        // Send payment receipt notification
        $this->sendPaymentReceipt($paymentData['customer_email'], $result);

        return $result;
    }

    /**
     * Validate credit card details
     *
     * @param array $card Card details (number, cvv, expiry)
     * @return array Validation result
     */
    public function validateCard(array $card): array
    {
        // Basic validation logic
        $isValid = strlen($card['number']) >= 13 &&
                   strlen($card['cvv']) >= 3 &&
                   !empty($card['expiry']);

        return [
            'valid' => $isValid,
            'card_type' => $this->detectCardType($card['number']),
            'last_four' => substr($card['number'], -4)
        ];
    }

    /**
     * Process refund for a transaction
     *
     * @param string $transactionId Original transaction ID
     * @param float $amount Refund amount
     * @return array Refund result
     */
    public function refund(string $transactionId, float $amount): array
    {
        // Mock refund processing
        return [
            'success' => true,
            'refund_id' => uniqid('ref_'),
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'timestamp' => time()
        ];
    }

    /**
     * Detect card type from number
     *
     * @param string $cardNumber Card number
     * @return string Card type (visa, mastercard, amex, etc.)
     */
    private function detectCardType(string $cardNumber): string
    {
        $firstDigit = substr($cardNumber, 0, 1);

        switch ($firstDigit) {
            case '4':
                return 'visa';
            case '5':
                return 'mastercard';
            case '3':
                return 'amex';
            default:
                return 'unknown';
        }
    }

    /**
     * Send payment receipt via notification service
     *
     * @param string $email Customer email
     * @param array $paymentData Payment transaction data
     * @return void
     */
    private function sendPaymentReceipt(string $email, array $paymentData): void
    {
        try {
            // External API call to notification-service
            $response = $this->httpClient->post(
                $this->notificationService . '/api/notifications/send',
                [
                    'json' => [
                        'recipient' => $email,
                        'template' => 'payment_receipt',
                        'data' => [
                            'transaction_id' => $paymentData['transaction_id'],
                            'amount' => $paymentData['amount'],
                            'timestamp' => $paymentData['timestamp']
                        ]
                    ]
                ]
            );
        } catch (\Exception $e) {
            // Log error but don't fail payment
            error_log("Failed to send payment receipt: " . $e->getMessage());
        }
    }
}
