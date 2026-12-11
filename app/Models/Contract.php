<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    protected $fillable = [
        'job_listing_id', 'application_id', 'owner_id', 'worker_id',
        'title', 'scope', 'amount', 'deadline',
    ];

    protected $casts = [
        'deadline' => 'date',
        'amount' => 'decimal:2',
    ];

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class)->withTrashed();
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'worker_id');
    }
}