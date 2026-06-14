<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'classes';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'nama',
        'tingkat',
        'jurusan',
        'nomor',
    ];

    /**
     * Get all students in this class.
     */
    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'class_id');
    }

    /**
     * Get all assessment sessions targeting this class.
     */
    public function sessionsAsesmen(): HasMany
    {
        return $this->hasMany(SessionAsesmen::class, 'class_id');
    }

    /**
     * Get formatted class name (e.g., "X-IPA-1").
     */
    public function getFormattedNameAttribute(): string
    {
        return $this->nama;
    }
}
