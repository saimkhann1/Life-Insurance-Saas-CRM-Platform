<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stage extends Model
{
    protected $fillable = ['pipeline_id', 'name', 'order', 'color', 'is_won', 'is_lost'];

    public function pipeline()
    {
        return $this->belongsTo(Pipeline::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'current_stage_id');
    }
}