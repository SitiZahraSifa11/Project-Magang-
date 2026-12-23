<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'username',
        'email',
        'google_id',
        'password',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected ?array $cachedPermissionSlugs = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * User memiliki satu Role
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * User memproses banyak pembayaran
     */
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    /**
     * User memiliki banyak activity log
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->role?->nama_role === 'Administrator') {
            return true;
        }

        if ($this->cachedPermissionSlugs === null) {
            $this->cachedPermissionSlugs = $this->role
                ? $this->role->permissions()->pluck('slug')->all()
                : [];
        }

        return in_array($slug, $this->cachedPermissionSlugs, true);
    }

    public function hasAnyPermission(array $slugs): bool
    {
        foreach ($slugs as $slug) {
            if ($this->hasPermission($slug)) {
                return true;
            }
        }

        return false;
    }
    
    
}