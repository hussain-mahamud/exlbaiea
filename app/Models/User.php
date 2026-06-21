<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // Role constants
    const SUPER_ADMIN = 'super_admin';
    const PRESIDENT   = 'president';
    const SECRETARY   = 'secretary';
    const MEMBER      = 'member';

    // Status constants
    const PENDING   = 'pending';
    const ACTIVE    = 'active';
    const INACTIVE  = 'inactive';
    const SUSPENDED = 'suspended';
    const BLOCKED   = 'blocked';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Role checks ────────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::SUPER_ADMIN, self::PRESIDENT, self::SECRETARY]);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::SUPER_ADMIN;
    }

    public function isPresident(): bool
    {
        return $this->role === self::PRESIDENT;
    }

    public function isSecretary(): bool
    {
        return $this->role === self::SECRETARY;
    }

    public function isMember(): bool
    {
        return $this->role === self::MEMBER;
    }

    // ─── Status checks ──────────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === self::ACTIVE;
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isBlocked(): bool
    {
        return $this->status === self::BLOCKED;
    }

    public function canLogin(): bool
    {
        return $this->status === self::ACTIVE;
    }

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function payments()
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function approvals()
    {
        return $this->hasMany(MembershipApproval::class, 'member_id');
    }

    public function givenApprovals()
    {
        return $this->hasMany(MembershipApproval::class, 'approver_id');
    }
}
