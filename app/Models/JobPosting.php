<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_ARCHIVED = 'archived';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING,
        self::STATUS_OPEN,
        self::STATUS_CLOSED,
        self::STATUS_ARCHIVED,
    ];

    public const WORKPLACES = ['onsite', 'remote', 'hybrid'];

    public const EMPLOYMENT_TYPES = ['full_time', 'part_time', 'contract', 'internship'];

    public const EXPERIENCE_LEVELS = ['entry', 'mid', 'senior', 'lead'];

    protected $fillable = [
        'organization_id',
        'posted_by',
        'title',
        'slug',
        'description',
        'requirements',
        'location',
        'workplace',
        'employment_type',
        'experience_level',
        'salary_min',
        'salary_max',
        'currency',
        'vacancies',
        'status',
        'review_note',
        'views_count',
        'posted_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'posted_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /* -----------------------------------------------------------------
     |  Scopes
     | -----------------------------------------------------------------
     */

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN)
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            $q->where('title', 'like', $like)
                ->orWhere('location', 'like', $like)
                ->orWhereHas('organization', fn (Builder $o) => $o->where('name', 'like', $like));
        });
    }

    /* -----------------------------------------------------------------
     |  Helpers
     | -----------------------------------------------------------------
     */

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function salaryRangeLabel(): string
    {
        $fmt = fn ($v) => $v === null ? null : $this->currency.' '.number_format((float) $v);

        return match (true) {
            $fmt($this->salary_min) !== null && $fmt($this->salary_max) !== null
                => $fmt($this->salary_min).' – '.$fmt($this->salary_max),
            $fmt($this->salary_min) !== null => 'From '.$fmt($this->salary_min),
            $fmt($this->salary_max) !== null => 'Up to '.$fmt($this->salary_max),
            default => 'Not disclosed',
        };
    }

    public static function generateSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'job';
        $slug = $base;
        $n = 2;

        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }

    public function linesOf(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /* -----------------------------------------------------------------
     |  Relationships
     | -----------------------------------------------------------------
     */

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function postedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'posted_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}