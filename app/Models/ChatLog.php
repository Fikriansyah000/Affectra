<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatLog extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'chat_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'session_id',
        'sender',
        'message',
        'stage',
        'stage_number',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'stage_number' => 'integer',
        ];
    }

    /**
     * Get the student who sent/received this message.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the session this log belongs to.
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(SessionAsesmen::class, 'session_id');
    }

    /**
     * Check if this message is from the bot.
     */
    public function isBot(): bool
    {
        return $this->sender === 'bot';
    }

    /**
     * Check if this message is from the user.
     */
    public function isUser(): bool
    {
        return $this->sender === 'user';
    }
}
