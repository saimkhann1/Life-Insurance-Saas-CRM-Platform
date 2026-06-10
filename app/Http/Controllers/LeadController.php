<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Activity;
use App\Jobs\RunWorkflowJob;
use App\Http\Requests\Api\IndexLeadRequest;
use App\Http\Requests\Api\StoreLeadRequest;
use App\Http\Requests\Api\UpdateLeadRequest;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index(IndexLeadRequest $request)
    {
        $query = Lead::with(['assignedTo', 'pipeline', 'currentStage']);

        if ($request->filled('stage_id')) {
            $query->where('current_stage_id', $request->stage_id);
        }
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        return response()->json($query->paginate(20));
    }

    public function store(StoreLeadRequest $request)
    {
        $validated = $request->validated();
        $validated['tenant_id'] = Auth::user()->tenant_id;
        
        $lead = Lead::create($validated);

        // Polymorphic activity log
        Activity::create([
            'tenant_id' => Auth::user()->tenant_id,
            'activitable_type' => Lead::class,
            'activitable_id' => $lead->id,
            'user_id' => Auth::id(),
            'type' => 'note',
            'content' => 'Lead created',
        ]);

        // Trigger automation via Queue Job
        RunWorkflowJob::dispatch('lead.created', $lead);

        return response()->json($lead, 201);
    }

    public function show(Lead $lead)
    {
        $this->authorizeTenant($lead);
        return response()->json($lead->load(['activities', 'tasks', 'appointments', 'messages']));
    }

    public function update(UpdateLeadRequest $request, Lead $lead)
    {
        $this->authorizeTenant($lead);
        $oldStage = $lead->current_stage_id;

        $lead->update($request->validated());

        if ($oldStage != $lead->current_stage_id) {
            RunWorkflowJob::dispatch('stage.changed', $lead, ['old_stage_id' => $oldStage]);
        }

        return response()->json($lead);
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeTenant($lead);
        Lead::destroy($lead->id);
        return response()->json(null, 204);
    }

    protected function authorizeTenant($model)
    {
        if (Auth::user()->role !== 'super-admin' && $model->tenant_id !== Auth::user()->tenant_id) {
            abort(403, 'Unauthorized');
        }
    }
}