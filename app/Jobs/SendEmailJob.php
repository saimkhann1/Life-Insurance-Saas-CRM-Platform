<?php

namespace App\Jobs;

use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;

class SendEmailJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $email,
        public string $subject,
        public string $body,
        public ?Model $triggerModel = null,
    ) {}

    public function handle(EmailService $emailService): void
    {
        $emailService->send($this->email, $this->subject, $this->body, $this->triggerModel);
    }
}
