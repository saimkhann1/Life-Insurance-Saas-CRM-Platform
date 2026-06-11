<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Workflow;
use App\Services\AutomationService;

class RunWorkflowJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    public $triggerEvent;
    public $model;
    public $extraData;

    public function __construct($triggerEvent, $model, $extraData = [])
    {
        $this->triggerEvent = $triggerEvent;
        $this->model = $model;
        $this->extraData = $extraData;
    }

    public function handle(AutomationService $automationService)
    {
        $tenantId = $this->model->tenant_id ?? $this->extraData['tenant_id'] ?? null;
        if (!$tenantId) return;

        $workflows = Workflow::query()
            ->where('tenant_id', $tenantId)
            ->where('trigger_event', $this->triggerEvent)
            ->where('is_active', true)
            ->get();

        foreach ($workflows as $workflow) {
            $automationService->executeWorkflow($workflow, $this->model, $this->extraData);
        }
    }
}