<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    public const PAYMENT_METHODS = [
        'Dummy Card',
        'Dummy UPI',
        'Dummy NetBanking',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'payment_method',
        'transaction_id',
        'amount',
        'payment_status',
        'jobs_used',
        'starts_at',
        'expires_at',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Get the HR user who purchased this subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the plan associated with this subscription.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    /**
     * Calculate how many job posts remain on this subscription.
     */
    public function remainingJobs(): int
    {
        if (! $this->plan) {
            return 0;
        }

        return max(0, $this->plan->job_limit - $this->jobs_used);
    }

    /**
     * Check whether this subscription can still be used to post jobs.
     */
    public function isValid(): bool
    {
        return $this->status === 'active'
            && $this->expires_at->isFuture()
            && $this->remainingJobs() > 0;
    }
}
