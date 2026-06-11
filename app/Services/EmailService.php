<?php

namespace App\Services;

use App\Models\Message;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function send(string $to, string $subject, string $body, ?Model $triggerModel = null): void
    {
        try {
            Mail::raw($body, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });

            Message::create([
                'tenant_id' => $triggerModel?->tenant_id ?? Auth::user()?->tenant_id,
                'messagable_type' => $triggerModel ? $triggerModel::class : 'App\Models\Lead',
                'messagable_id' => $triggerModel?->id,
                'direction' => 'outbound',
                'channel' => 'email',
                'from' => config('mail.from.address'),
                'to' => $to,
                'subject' => $subject,
                'body' => $body,
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Email sending failed: '.$e->getMessage());
            throw $e;
        }
    }
}
