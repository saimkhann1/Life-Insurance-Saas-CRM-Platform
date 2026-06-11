<?php

namespace App\Services;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookDeliveryService implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $url,
        public array $payload,
    ) {}

    public function handle(): void
    {
        try {
            Http::timeout(10)
                ->post($this->url, $this->payload)
                ->throw();
        } catch (\Exception $e) {
            Log::error('Webhook delivery failed: '.$e->getMessage(), [
                'url' => $this->url,
            ]);

            throw $e;
        }
    }
}
