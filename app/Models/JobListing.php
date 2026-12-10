<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'budget',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'budget' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', 'open')
                     ->whereDate('deadline', '>=', now());
    }

    public function canAcceptApplications(): bool
    {
        return $this->status === 'open' && ($this->deadline->isFuture() || $this->deadline->isToday());
    }
    use Illuminate\Database\Eloquent\Relations\HasMany;
    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}