<?php

namespace App\Models;

use Database\Factories\SkillAssessmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkillAssessment extends Model
{
    /** @use HasFactory<SkillAssessmentFactory> */
    use HasFactory;

    public const LEVEL_BEGINNER = 'beginner';
    public const LEVEL_INTERMEDIATE = 'intermediate';
    public const LEVEL_ADVANCED = 'advanced';

    protected $fillable = [
        'user_id',
        'skill_name',
        'score',
        'level',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'assessed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
