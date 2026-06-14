<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'api_logs';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'endpoint',
        'request_payload',
        'response_body',
        'status_code',
        'error_message',
        'duration_ms',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'duration_ms' => 'integer',
        ];
    }

    /**
     * Check if this log entry represents an error.
     */
    public function isError(): bool
    {
        return $this->error_message !== null || ($this->status_code && $this->status_code >= 400);
    }
}
