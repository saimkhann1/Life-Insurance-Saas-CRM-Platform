<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','subdomain',  'email', 'phone', 'settings',
        'suspended_at', 'trial_ends_at', 'current_subscription_plan_id'
    ];
    protected $casts = [ 
        'settings' => 'array',
        'suspended_at' => 'datetime',
        'trial_ends_at' => 'datetime',
    ];
     public function users(): HasMany
     {
        return $this->hasMany(User::class);
     }
     public function leads(): HasMany
     {
         return $this->hasMany(Lead::class);
     }
 
     public function pipelines(): HasMany
     {
         return $this->hasMany(Pipeline::class);
     }
     public function isSuspended(): bool
     {
        return !is_null($this->suspended_at);
     }

}
