<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

/**
 * Customer profile management controller
 */
class ProfileController
{
    private $httpClient;

    public function __construct()
    {
        $this->httpClient = new Client();
    }

    /**
     * Get customer profile
     *
     * GET /api/profile/{id}
     */
    public function getProfile(Request $request, string $customerId)
    {
        // Validate authentication with auth-service
        $authHeader = $request->header('Authorization');
        $isValid = $this->validateAuth($authHeader);

        if (!$isValid) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Fetch customer profile
        $customer = Customer::find($customerId);

        return response()->json([
            'customer_id' => $customer->id,
            'email' => $customer->email,
            'name' => $customer->name,
            'created_at' => $customer->created_at
        ]);
    }

    /**
     * Update customer profile
     *
     * PUT /api/profile/{id}
     */
    public function updateProfile(Request $request, string $customerId)
    {
        $customer = Customer::find($customerId);
        $customer->update($request->only(['name', 'email']));

        return response()->json(['success' => true, 'customer' => $customer]);
    }

    /**
     * Validate authentication with auth-service
     *
     * External API call to auth-service microservice
     */
    private function validateAuth(string $authHeader): bool
    {
        try {
            $response = $this->httpClient->post(
                env('AUTH_SERVICE_URL') . '/api/auth/validate',
                [
                    'headers' => ['Authorization' => $authHeader]
                ]
            );

            $result = json_decode($response->getBody(), true);
            return $result['valid'] ?? false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
