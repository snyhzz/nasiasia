<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use App\Models\WhatsAppLog;
use Illuminate\Support\Facades\Log;

class WhatsAppHelper
{
    /**
     * Send WhatsApp message using Fonnte API
     *
     * @param string $phone
     * @param string $message
     * @param int|null $orderId
     * @param string|null $messageType
     * @return bool
     */
    public static function send($phone, $message, $orderId = null, $messageType = null)
    {
        try {
            // Format phone number (remove leading 0, add 62)
            $phone = self::formatPhoneNumber($phone);

            $client = new Client();
            $apiUrl = config('nasiasia.whatsapp_api_url');
            $apiToken = config('nasiasia.whatsapp_api_token');

            // Create WhatsApp log
            $log = WhatsAppLog::create([
                'order_id' => $orderId,
                'phone_number' => $phone,
                'message' => $message,
                'message_type' => $messageType,
                'status' => 'pending',
            ]);

            // Send request to Fonnte API
            $response = $client->post($apiUrl, [
                'headers' => [
                    'Authorization' => $apiToken,
                ],
                'form_params' => [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62',
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);

            // Update log
            $log->update([
                'status' => 'sent',
                'response' => json_encode($result),
                'sent_at' => now(),
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('WhatsApp send error: ' . $e->getMessage());

            // Update log with error
            if (isset($log)) {
                $log->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }

            return false;
        }
    }

    /**
     * Format phone number to international format
     *
     * @param string $phone
     * @return string
     */
    private static function formatPhoneNumber($phone)
    {
        // Remove all non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // If starts with 0, replace with 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // If doesn't start with 62, add it
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        return $phone;
    }
}
