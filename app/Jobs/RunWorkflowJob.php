<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Models\Workflow;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunWorkflowJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $triggerEvent,
        public Lead $lead,
        public array $context = [],
    ) {}

    public function handle(): void
    {
        $workflows = Workflow::query()
            ->where('tenant_id', $this->lead->tenant_id)
            ->where('trigger_event', $this->triggerEvent)
            ->where('is_active', true)
            ->get();

        foreach ($workflows as $workflow) {
            // Action execution will be implemented per workflow action types.
        }
    }
}
