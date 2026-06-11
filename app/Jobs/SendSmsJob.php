<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\SmsService;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public $phone;
    public $message;
    public $leadId;
    public $tenantId;

    public function __construct($phone, $message, $leadId = null, $tenantId = null)
    {
        $this->phone = $phone;
        $this->message = $message;
        $this->leadId = $leadId;
        $this->tenantId = $tenantId;
    }

    public function handle(SmsService $smsService)
    {
        $smsService->send($this->phone, $this->message, $this->leadId, $this->tenantId);
    }
}