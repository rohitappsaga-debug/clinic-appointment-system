<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'last_login_at',
        'invite_token',
        'invite_expires_at',
        'clinic_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'invite_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'last_login_at'      => 'datetime',
            'invite_expires_at'  => 'datetime',
            'password'           => 'hashed',
        ];
    }

    /* ---------------------------------- Scopes ---------------------------------- */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeActiveNow($query)
    {
        // Users who had activity in the last 15 minutes
        return $query->where('last_login_at', '>=', now()->subMinutes(15));
    }

    /* --------------------------------- Helpers ---------------------------------- */

    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name));
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last  = strtoupper(substr($parts[1] ?? $parts[0] ?? '', 0, 1));
        return $first . $last;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'active'    => 'green',
            'invited'   => 'yellow',
            'suspended' => 'red',
            default     => 'slate',
        };
    }

    /* -------------------------------- Relations --------------------------------- */

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
}
