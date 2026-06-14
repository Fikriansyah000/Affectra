<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssessmentQuestion extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'assessment_questions';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'tahap',
        'pertanyaan',
        'contoh_penyampaian',
        'is_active',
        'urutan',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    /**
     * Scope to get only active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by tahap.
     */
    public function scopeByTahap($query, string $tahap)
    {
        return $query->where('tahap', $tahap);
    }

    /**
     * Scope to get questions ordered by their urutan.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan');
    }
}
