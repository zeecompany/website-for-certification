<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'course_id',
        'user_id',
        'status',
        'progress_percent',
        'final_grade',
        'enrolled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'final_grade' => 'decimal:2',
            'enrolled_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    /** The certificate (if any) issued for this user + course pair. */
    public function certificate(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Certificate::class)
            ->whereColumn('certificates.user_id', 'enrollments.user_id')
            ->whereColumn('certificates.course_id', 'enrollments.course_id');
    }

    public function isCompleted(): bool
    {
        return $this->progress_percent >= 100;
    }
}