<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use Illuminate\Support\Facades\Log;

class ByosController extends Controller
{

 /**
     * Send a quote as an email attachment
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
     
    public function createVariant(Request $request)
    {
        // Set longer timeout for variant creation
        ini_set('max_execution_time', 30);
        
        $shopDomain = env('SHOPIFY_STORE');
        $accessToken = env('SHOPIFY_ACCESS_TOKEN');
        
        $productId = $request->input('product_id');
        $customPrice = $request->input('custom_price');
        $customer_id = $request->input('customer_id');
        $weight = $request->input('display_weight');
        $weight_unit = 'lb';
        
        try {
            // Optional: Check if similar variant already exists to avoid creating duplicates
            $existingVariant = $this->checkExistingVariant($shopDomain, $accessToken, $productId, $customPrice);
            
            if ($existingVariant) {
                return response()->json([
                    'message' => 'Using existing variant',
                    'variant_id' => $existingVariant['id'],
                ]);
            }
            
            // Create new variant with optimized client
            $variant = $this->createShopifyVariant($shopDomain, $accessToken, $productId, $customPrice, $weight, $weight_unit);
            
            return response()->json([
                'message' => 'Product added to cart with custom price!',
                'variant_id' => $variant['variant']['id'],
            ]);
            
        } catch (\Exception $e) {

             Log::error('Error creating Shopify variant dealer', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            
            return response()->json([ 
                'error' => $e->getMessage(),
            ], 500);
        }
    }
 

    // Optional function to check for existing variants with similar properties
    private function checkExistingVariant(string $shopDomain, string $accessToken, string $productId, string $customPrice): ?array
    {
        try {
            $client = new Client([
                'timeout' => 10, // Increase timeout for Shopify API
                'connect_timeout' => 5
            ]);
            
            $response = $client->get("https://{$shopDomain}/admin/api/2024-04/products/{$productId}/variants.json", [
                'headers' => [
                    'X-Shopify-Access-Token' => "{$accessToken}",
                    'Content-Type' => 'application/json'
                ]
            ]);
            
            $variants = json_decode($response->getBody(), true)['variants'];
            
            // Look for a variant with matching price and SKU prefix
            foreach ($variants as $variant) {
                if (
                    (string)$variant['price'] === (string)$customPrice && 
                    strpos($variant['sku'] ?? '', 'sku-') === 0
                ) {
                    return $variant;
                }
            }
            
            return null;
        } catch (\Exception $e) {
            // Just return null if we can't find a variant - we'll create a new one
            return null;
        }
    }

    private function createShopifyVariant(string $shopDomain, string $accessToken, string $productId, string $customPrice, float $weight = 0, string $weight_unit = 'lb'): array
    {
        try {
            $client = new Client([
                'timeout' => 10, // Increase timeout
                'connect_timeout' => 5
            ]);

            $variantData = [
                'variant' => [
                    'price' => $customPrice,
                    'sku' => 'sku-' . uniqid(),
                    'option1' => 'custom-price-' . uniqid(),
                    'inventory_management' => null,
                    'weight' => $weight,
                    'weight_unit' => $weight_unit
                ],
            ];

            $response = $client->post("https://{$shopDomain}/admin/api/2024-04/products/{$productId}/variants.json", [
                'headers' => [
                    'X-Shopify-Access-Token' => "{$accessToken}",
                    'Access-Control-Allow-Origin' => '*',
                    'Content-Type' => 'application/json'
                ],
                'body' => json_encode($variantData)
            ]);

            $responseBody = $response->getBody();
            $variant = json_decode($responseBody, true);

            if ($response->getStatusCode() !== 201) {
                throw new \Exception("Failed to create variant: " . ($variant['errors'] ?? 'Unknown error'));
            }

            return $variant;
        } catch (\Exception $e) {
            throw new \Exception('Error creating Shopify variant: ' . $e->getMessage());
        }
    }
}