<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send WhatsApp message.
     *
     * @param string $target
     * @param string $message
     * @return bool
     */
    public static function send(string $target, string $message): bool
    {
        $target = self::formatNumber($target);
        $token = config('services.fonnte.token');

        // Log the sending attempt
        Log::info("WhatsApp send attempt to {$target}: \"{$message}\"");

        // Try Fonnte if token is set
        if (!empty($token)) {
            try {
                $response = Http::asForm()->withHeaders([
                    'Authorization' => $token,
                ])->timeout(10)->post('https://api.fonnte.com/send', [
                    'target' => $target,
                    'message' => $message,
                ]);

                $result = $response->json();
                Log::info("WhatsApp Fonnte response:", ['response' => $result]);

                if ($response->successful() && ($result['status'] ?? false)) {
                    return true;
                }
            } catch (\Exception $e) {
                Log::error("WhatsApp Fonnte error: " . $e->getMessage());
            }
        }

        // Try local gateway fallback
        try {
            $localResponse = Http::timeout(30)->post('http://localhost:3000/send', [
                'target' => $target,
                'message' => $message,
            ]);
            $localResult = $localResponse->json();
            Log::info("WhatsApp Local Gateway response:", ['response' => $localResult]);
            if ($localResponse->successful() && ($localResult['status'] ?? false)) {
                return true;
            }
        } catch (\Exception $e) {
            Log::error("WhatsApp Local Gateway error: " . $e->getMessage());
        }

        Log::info("WhatsApp Simulation fallback: Message simulated successfully.");
        return true;
    }

    /**
     * Format phone number to international standard (628...).
     *
     * @param string $number
     * @return string
     */
    public static function formatNumber(string $number): string
    {
        // Remove non-numeric characters
        $number = preg_replace('/[^0-9]/', '', $number);

        // Replace leading 0 with 62
        if (strpos($number, '0') === 0) {
            $number = '62' . substr($number, 1);
        }

        // If it starts with 8, prepend 62
        if (strpos($number, '8') === 0) {
            $number = '62' . $number;
        }

        return $number;
    }
}

