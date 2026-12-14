<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'google_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function workerSkills(): HasMany
    {
        return $this->hasMany(WorkerSkill::class);
    }

    public function skillAssessmentsGiven(): HasMany
    {
        return $this->hasMany(SkillAssessment::class, 'assessor_id');
    }

    public function skillAssessmentsReceived(): HasManyThrough
    {
        return $this->hasManyThrough(
            SkillAssessment::class,
            WorkerSkill::class
        );
    }

    public function contractsAsOwner(): HasMany
    {
        return $this->hasMany(Contract::class, 'owner_id');
    }

    public function contractsAsWorker(): HasMany
    {
        return $this->hasMany(Contract::class, 'worker_id');
    }
}
