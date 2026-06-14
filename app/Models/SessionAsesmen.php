<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionAsesmen extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'sessions_asesmen';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'guru_id',
        'class_id',
        'mata_pelajaran',
        'topik',
        'pertemuan_ke',
        'total_pertemuan',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'pertemuan_ke' => 'integer',
            'total_pertemuan' => 'integer',
        ];
    }

    /**
     * Get the teacher who created this session.
     */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    /**
     * Get the target class for this session.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    /**
     * Get the students assigned to this session (many-to-many via pivot).
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'session_students', 'session_id', 'student_id')
                    ->using(SessionStudent::class)
                    ->withPivot(['started_at', 'completed_at'])
                    ->withTimestamps();
    }

    /**
     * Get the session_students pivot records.
     */
    public function sessionStudents(): HasMany
    {
        return $this->hasMany(SessionStudent::class, 'session_id');
    }

    /**
     * Get the chat logs for this session.
     */
    public function chatLogs(): HasMany
    {
        return $this->hasMany(ChatLog::class, 'session_id');
    }

    /**
     * Get the affective mappings for this session.
     */
    public function affectiveMappings(): HasMany
    {
        return $this->hasMany(AffectiveMapping::class, 'session_id');
    }
}
