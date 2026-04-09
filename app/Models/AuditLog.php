<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'event',
        'target_type',
        'target_id',
        'description',
        'ip_address',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Log an event
     */
    public static function record(string $event, string $description, $targetType = null, $targetId = null, array $metadata = [])
    {
        return static::create([
            'user_id'     => auth()->id(),
            'event'       => $event,
            'target_type' => $targetType,
            'target_id'   => $targetId,
            'description' => $description,
            'ip_address'  => request()->ip(),
            'metadata'    => $metadata,
        ]);
    }
}
