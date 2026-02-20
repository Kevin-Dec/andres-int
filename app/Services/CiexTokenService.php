<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\CiexToken;

class CiexTokenService
{
    public function obtenerToken()
    {
        try {

            $response = Http::withOptions([
                'verify' => false, // CRITICO por SSL CIEX
                'timeout' => 60,
            ])
            ->asForm()
            ->post(config('services.ciex.token_url'), [
                'client_id' => config('services.ciex.client_id'),
                'client_secret' => config('services.ciex.client_secret'),
                'grant_type' => 'password',
                'username' => config('services.ciex.username'),
                'password' => config('services.ciex.password'),
            ]);

            Log::info('CIEX TOKEN STATUS', [
                'status' => $response->status()
            ]);

            if (!$response->successful()) {
                Log::error('CIEX TOKEN ERROR', [
                    'body' => $response->body()
                ]);
                return null;
            }

            $data = $response->json();

            // Guardar en BD
            CiexToken::create([
                'access_token' => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_in' => $data['expires_in'],
                'refresh_expires_in' => $data['refresh_expires_in'],
                'token_type' => $data['token_type'],
                'created_at' => now()
            ]);

            return $data;

        } catch (\Exception $e) {

            Log::error('CIEX TOKEN EXCEPTION', [
                'error' => $e->getMessage()
            ]);

            return null;
        }
    }
}
