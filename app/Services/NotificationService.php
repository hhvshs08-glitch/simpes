<?php

namespace App\Services;

use App\Models\Pesantren;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send WhatsApp message via Fonnte or Wablas API, or simulate in dev.
     */
    public function sendWhatsApp(string $phone, string $message, ?Pesantren $pesantren = null): array
    {
        // Sanitize phone number (e.g. 0812... -> 62812...)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $apiKey = $pesantren?->wa_api_key ?? config('services.whatsapp.api_key');
        $provider = $pesantren?->wa_provider ?? 'fonnte';

        if (empty($apiKey)) {
            // Development simulation mode
            Log::info("[WhatsApp Simulated to {$cleanPhone} via {$provider}]: {$message}");
            return [
                'success' => true,
                'status' => 'simulated',
                'target' => $cleanPhone,
                'message' => $message,
            ];
        }

        try {
            if ($provider === 'fonnte') {
                $response = Http::withHeaders([
                    'Authorization' => $apiKey,
                ])->post('https://api.fonnte.com/send', [
                    'target' => $cleanPhone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

                return [
                    'success' => $response->successful(),
                    'response' => $response->json(),
                ];
            } else {
                // Wablas
                $domain = 'https://tegal.wablas.com';
                $response = Http::withHeaders([
                    'Authorization' => $apiKey,
                ])->post("{$domain}/api/send-message", [
                    'phone' => $cleanPhone,
                    'message' => $message,
                ]);

                return [
                    'success' => $response->successful(),
                    'response' => $response->json(),
                ];
            }
        } catch (\Exception $e) {
            Log::error("Failed to send WA to {$cleanPhone}: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
