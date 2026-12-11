<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    public const JOB_TYPES = [
        'Full-time',
        'Part-time',
        'Internship',
        'Contract',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jobs_listing';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'company',
        'location',
        'job_type',
        'salary',
        'description',
    ];

    /**
     * Get the employer who posted this job.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the applications submitted for this job.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
