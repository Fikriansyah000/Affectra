<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'role',
        'class_id',
        'nis',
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

    // ─── Role Helpers ────────────────────────────────────────

    /**
     * Check if the user is a teacher.
     */
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    /**
     * Check if the user is a student.
     */
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    // ─── Relationships ───────────────────────────────────────

    /**
     * Get the class this user belongs to (students only).
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'class_id');
    }

    /**
     * Get sessions created by this teacher.
     */
    public function createdSessions(): HasMany
    {
        return $this->hasMany(SessionAsesmen::class, 'guru_id');
    }

    /**
     * Get sessions assigned to this student (many-to-many).
     */
    public function assignedSessions()
    {
        return $this->belongsToMany(SessionAsesmen::class, 'session_students', 'student_id', 'session_id')
                    ->using(SessionStudent::class)
                    ->withPivot(['started_at', 'completed_at'])
                    ->withTimestamps();
    }

    /**
     * Get chat logs by this student.
     */
    public function chatLogs(): HasMany
    {
        return $this->hasMany(ChatLog::class, 'student_id');
    }

    /**
     * Get affective mappings for this student.
     */
    public function affectiveMappings(): HasMany
    {
        return $this->hasMany(AffectiveMapping::class, 'student_id');
    }
}
