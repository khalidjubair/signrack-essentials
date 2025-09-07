<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class ZohoCrmService
{
    protected ZohoTokenService $tokens;
    protected string $base;

    public function __construct(ZohoTokenService $tokens)
    {
        $this->tokens = $tokens;
        $this->base   = config('services.zoho.crm_base', 'https://www.zohoapis.com');
    }

    /**
     * Create a Lead in Zoho CRM (v2)
     * @param array $payload fields match Zoho API names (e.g. Last_Name, Company, LEADCF6, etc.)
     */
    public function createLead(array $payload): array
    {
        $token = $this->tokens->getAccessToken();
        $url   = rtrim($this->base, '/') . '/crm/v2/Leads';

        $make = function(string $tkn) use ($url, $payload) {
            return Http::withToken($tkn)->post($url, ['data' => [ $payload ]]);
        };

        $res = $make($token);

        // Retry on 401 (expired token)
        if ($res->status() == 401) {
            $this->tokens->clearCached();
            $token = $this->tokens->getAccessToken();
            $res = $make($token);
        }

        if ($res->failed()) {
            throw new Exception("Zoho CRM createLead failed: " . $res->body(), $res->status());
        }

        return $res->json();
    }
}
