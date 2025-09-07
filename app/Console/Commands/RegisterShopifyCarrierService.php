<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RegisterShopifyCarrierService extends Command
{
    protected $signature = 'shopify:register-carrier';
    protected $description = 'Register custom carrier service with Shopify';

    public function handle()
    {
        $shopify_domain = trim(config('services.shopify.domain'), '/');
        $shopify_token = config('services.shopify.admin_token');
        $app_url = trim(config('app.url'), '/');

        $this->info("Registering carrier service...");
        $this->info("Domain: {$shopify_domain}");
        
        $response = Http::withHeaders([
            'X-Shopify-Access-Token' => $shopify_token,
            'Content-Type' => 'application/json',
        ])->post("https://{$shopify_domain}/admin/api/2025-01/carrier_services.json", [
            "carrier_service" => [
                "name" => "Custom Shipping Rate",
                "callback_url" => "{$app_url}/api/shopify/shipping-rates",
                "service_discovery" => true,
                "format" => "json",
                "carrier_calculated" => true,
                "active" => true
            ]
        ]);

        if ($response->successful()) {
            $this->info("Carrier service registered successfully!");
        } else {
            $this->error("Error: " . $response->body());
        }
    }
}