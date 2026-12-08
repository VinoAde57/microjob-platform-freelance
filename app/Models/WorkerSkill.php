<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerSkill extends Model
{
    protected $fillable = ['name', 'skill_key', 'portfolio_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
