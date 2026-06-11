<?php

namespace App\Services;

use Twilio\Rest\Client;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            config('twilio.sid'),
            config('twilio.auth_token')
        );
    }

    public function send(string $to, string $body, $leadId = null, $tenantId = null)
    {
        try {
            $message = $this->twilio->messages->create($to, [
                'from' => config('twilio.phone_number'),
                'body' => $body,
            ]);

            // Store outgoing message
            Message::create([
                'tenant_id' => $tenantId ?? Auth::user()->tenant_id,
                'messagable_type' => 'App\Models\Lead',
                'messagable_id' => $leadId,
                'direction' => 'outbound',
                'channel' => 'sms',
                'from' => config('twilio.phone_number'),
                'to' => $to,
                'body' => $body,
                'metadata' => ['twilio_sid' => $message->sid],
            ]);

            return $message;
        } catch (\Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            throw $e;
        }
    }
}