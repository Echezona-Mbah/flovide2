<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Announcement extends Model
{
    //
    protected $fillable = [
        'title',
        'message',
        'type',
        'status',
        'priority',
        'target_audience',
        'target_country',
        'starts_at',
        'ends_at',
        'published_at',
        'is_dismissible',
        'action_label',
        'action_url',
        'created_by',
        'updated_by',
        'submission_token',
    ];

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
            'is_dismissible' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Scope: Published announcements.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope: Currently active announcements.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->published()
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>', now());
            });
    }


    /**
     * Scope: Filter announcements by audience.
     */
    public function scopeForAudience(
        Builder $query,
        string $audience,
        ?string $country = null
    ): Builder {
        return $query
            ->whereIn('target_audience', ['all', $audience])
            ->where(function ($query) use ($country) {
                $query->whereNull('target_country');

                if ($country !== null) {
                    $query->orWhere('target_country', $country);
                }
            });
    }
}
