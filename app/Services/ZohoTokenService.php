<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Exception;

class ZohoTokenService
{
    protected string $endpoint;
    protected string $clientId;
    protected string $clientSecret;
    protected string $refreshToken;
    protected int $ttl;

    public function __construct()
    {
        $this->endpoint     = config('services.zoho.accounts_base', 'https://accounts.zoho.com');
        $this->clientId     = env('ZOHO_CLIENT_ID');
        $this->clientSecret = env('ZOHO_CLIENT_SECRET');
        $this->refreshToken = env('ZOHO_REFRESH_TOKEN');
        $this->ttl          = 55 * 60; // seconds
    }

    public function getAccessToken(): string
    {
        return Cache::remember('zoho_access_token', $this->ttl, function () {
            $token = $this->refreshAccessToken();
            if (!$token) {
                throw new Exception('Unable to get Zoho access token');
            }
            return $token;
        });
    }

    public function refreshAccessToken(): ?string
    {
        $url = rtrim($this->endpoint, '/') . '/oauth/v2/token';

        $response = Http::asForm()->post($url, [
            'grant_type'    => 'refresh_token',
            'refresh_token' => $this->refreshToken,
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
        ]);

        if ($response->failed()) {
            Cache::forget('zoho_access_token');
            return null;
        }

        $data = $response->json();
        $access = $data['access_token'] ?? null;
        if ($access) {
            Cache::put('zoho_access_token', $access, $this->ttl);
        }
        return $access;
    }

    public function clearCached(): void
    {
        Cache::forget('zoho_access_token');
    }
}
