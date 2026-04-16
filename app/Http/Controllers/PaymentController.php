<?php

namespace App\Http\Controllers;

use App\Services\PaymentProcessor;
use Illuminate\Http\Request;

/**
 * Payment API controller
 *
 * HTTP endpoints for payment operations
 */
class PaymentController
{
    private $paymentProcessor;

    public function __construct(PaymentProcessor $paymentProcessor)
    {
        $this->paymentProcessor = $paymentProcessor;
    }

    /**
     * Process a payment
     *
     * POST /api/payments/process
     */
    public function processPayment(Request $request)
    {
        $result = $this->paymentProcessor->processPayment($request->all());
        return response()->json($result);
    }

    /**
     * Validate card details
     *
     * POST /api/payments/validate
     */
    public function validateCard(Request $request)
    {
        $result = $this->paymentProcessor->validateCard($request->input('card'));
        return response()->json($result);
    }

    /**
     * Process refund
     *
     * POST /api/payments/refund
     */
    public function refund(Request $request)
    {
        $result = $this->paymentProcessor->refund(
            $request->input('transaction_id'),
            $request->input('amount')
        );
        return response()->json($result);
    }
}
