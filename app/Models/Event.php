<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'academic_year_id',
        'semester_id',
        'created_by',
        'title',
        'description',
        'event_date',
        'login_starts_at',
        'login_ends_at',
        'logout_starts_at',
        'logout_ends_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'login_starts_at' => 'datetime',
            'login_ends_at' => 'datetime',
            'logout_starts_at' => 'datetime',
            'logout_ends_at' => 'datetime',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(Sanction::class);
    }
}
