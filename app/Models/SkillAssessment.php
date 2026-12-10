<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_skill_id',
        'assessor_id',
        'score',
        'feedback',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'assessed_at' => 'datetime',
        ];
    }

    public function workerSkill(): BelongsTo
    {
        return $this->belongsTo(WorkerSkill::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessor_id');
    }
}
