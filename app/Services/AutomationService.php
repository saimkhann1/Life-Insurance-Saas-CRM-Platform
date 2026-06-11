<?php

namespace App\Services;

use App\Models\Workflow;
use App\Jobs\SendSmsJob;
use App\Jobs\SendEmailJob;
use App\Models\Task;
use Illuminate\Support\Facades\Log;

class AutomationService
{
    public function executeWorkflow(Workflow $workflow, $triggerModel, array $extraData = [])
    {
        foreach ($workflow->actions as $action) {
            switch ($action['type']) {
                case 'send_sms':
                    $phone = $triggerModel->phone ?? $extraData['phone'] ?? null;
                    if ($phone) {
                        SendSmsJob::dispatch($phone, $action['params']['body'], $triggerModel->id, $workflow->tenant_id);
                    }
                    break;
                case 'send_email':
                    $email = $triggerModel->email ?? null;
                    if ($email) {
                        SendEmailJob::dispatch($email, $action['params']['subject'], $action['params']['body'], $triggerModel);
                    }
                    break;
                case 'assign_agent':
                    $triggerModel->update(['assigned_to' => $action['params']['user_id']]);
                    break;
                case 'move_stage':
                    $triggerModel->update(['current_stage_id' => $action['params']['stage_id']]);
                    break;
                case 'create_task':
                    Task::create([
                        'tenant_id' => $workflow->tenant_id,
                        'lead_id' => $triggerModel->id,
                        'assigned_to' => $action['params']['assigned_to'],
                        'title' => $action['params']['title'],
                        'due_date' => now()->addDays($action['params']['due_days']),
                        'priority' => $action['params']['priority'],
                        'status' => 'pending',
                    ]);
                    break;
                case 'fire_webhook':
                    WebhookDeliveryService::dispatch($action['params']['url'], $triggerModel->toArray());
                    break;
            }
        }
    }
}