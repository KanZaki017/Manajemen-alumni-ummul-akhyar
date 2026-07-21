<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The database table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
        'role',
        'jabatan',
        'foto_profil',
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
            'password' => 'hashed',
        ];
    }

    /**
     * Local query scope to get all admin variations
     */
    public function scopeAdmins($query)
    {
        return $query->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(TRIM(role))'), 
            ['admin', 'administrator', 'super_admin', 'superadmin']);
    }

    /**
     * Check if the user has an admin role (handles 'admin', 'administrator', etc. case-insensitively).
     */
        public function isAdmin(): bool
    {
        return in_array(strtolower(trim((string) $this->role)), ['admin', 'administrator', 'super_admin', 'superadmin'], true);
    }

    /**
     * Check if the user has a super admin role.
     */
    public function isSuperAdmin(): bool
    {
        return in_array(strtolower(trim((string) $this->role)), ['super_admin', 'superadmin'], true);
    }
}
