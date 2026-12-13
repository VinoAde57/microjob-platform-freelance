<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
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
        return $this->hasManyThrough(SkillAssessment::class, WorkerSkill::class);
    }
        public function contractsAsOwner(): HasMany
    {
        return $this->hasMany(Contract::class, 'owner_id');
    }

    public function contractsAsWorker(): HasMany
    {
        return $this->hasMany(Contract::class, 'worker_id');
    }

    public function ownedContracts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Contract::class, 'owner_id');
    }

    public function workerContracts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Contract::class, 'worker_id');
    }
}
