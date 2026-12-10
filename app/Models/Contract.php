<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contract extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_REVISION_REQUESTED = 'revision_requested';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_AWAITING_PAYMENT = 'awaiting_payment';

    public const STATUS_PAID = 'paid';

    protected $fillable = [
        'application_id',
        'job_listing_id',
        'owner_id',
        'worker_id',
        'amount',
        'deadline',
        'status',
        'revision_count',
        'submission_note',
        'submission_url',
        'revision_note',
        'submitted_at',
        'approved_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'deadline' => 'date',
            'revision_count' => 'integer',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Daftar status sesuai urutan alur kontrak (berguna untuk validasi dan filter).
     *
     * @return list<string>
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_ACTIVE,
            self::STATUS_SUBMITTED,
            self::STATUS_REVISION_REQUESTED,
            self::STATUS_APPROVED,
            self::STATUS_AWAITING_PAYMENT,
            self::STATUS_PAID,
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * withTrashed: lowongan yang diarsipkan (soft delete) tetap harus terbaca dari kontraknya.
     */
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