<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Models\Appointment;
use App\Models\Message;
use App\Models\Task;
use App\Models\pipeline;
use App\Models\stage;

class Lead extends Model
{
    use HasFactory;
    protected $fillable = [
        'tenant_id', 'assigned_to', 'pipeline_id', 'current_stage_id',
        'first_name', 'last_name', 'email', 'phone', 'custom_fields', 'tags',
        'score', 'last_contacted_at'
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'tags' => 'array',
        'last_contacted_at' => 'datetime',
    ];
    protected static function booted()
    {
        static::addGlobalScope('tenant', function ($query) {
            /** @var User|null $user */
            $user = Auth::user();

            if ($user && ! $user->isSuperAdmin()) {
                $query->where('tenant_id', $user->tenant_id);
            }
        });
    }
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function pipeline(): BelongsTo
    {
        return $this->belongsTo(Pipeline::class);
    }

    public function currentStage(): BelongsTo
    {
        return $this->belongsTo(Stage::class, 'current_stage_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'activitable');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function messages()
    {
        return $this->morphMany(Message::class, 'messagable');
    }
}

