<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectiveMapping extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'affective_mappings';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'session_id',
        'level',
        'confidence',
        'summary',
        'evidence',
        'raw_analysis',
    ];

    /**
     * Valid affective levels (Krathwohl taxonomy).
     */
    public const LEVELS = [
        'receiving',
        'responding',
        'valuing',
        'organization',
        'characterization',
    ];

    /**
     * Valid confidence levels.
     */
    public const CONFIDENCES = ['tinggi', 'sedang', 'rendah'];

    /**
     * Get the student this mapping belongs to.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the session this mapping belongs to.
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionAsesmen::class, 'session_id');
    }

    /**
     * Get the human-readable label for the affective level.
     */
    public function getLevelLabelAttribute(): string
    {
        return match ($this->level) {
            'receiving' => 'Receiving (Penerimaan)',
            'responding' => 'Responding (Tanggapan)',
            'valuing' => 'Valuing (Penghargaan)',
            'organization' => 'Organization (Pengorganisasian)',
            'characterization' => 'Characterization (Karakterisasi)',
            default => $this->level,
        };
    }
}
