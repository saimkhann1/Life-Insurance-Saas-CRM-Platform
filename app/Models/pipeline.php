<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pipeline extends Model
{
    protected $fillable = ['tenant_id', 'name', 'description', 'is_default'];

    public function stages()
    {
        return $this->hasMany(Stage::class)->orderBy('order');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
