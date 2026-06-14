<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SessionStudent extends Pivot
{
    /**
     * The table associated with the model.
     */
    protected $table = 'session_students';

    /**
     * Indicates if the IDs are auto-incrementing.
     */
    public $incrementing = true;

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'session_id',
        'student_id',
        'started_at',
        'completed_at',
        'remaining_seconds',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the session this record belongs to.
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionAsesmen::class, 'session_id');
    }

    /**
     * Get the student this record belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Check if the student has completed this session.
     */
    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Check if the student has started this session.
     */
    public function isStarted(): bool
    {
        return $this->started_at !== null;
    }

    /**
     * Check if the session is still active (started but not completed).
     */
    public function isActive(): bool
    {
        return $this->isStarted() && !$this->isCompleted();
    }
}
