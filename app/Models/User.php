<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, LogsActivity, Notifiable;

    public const ROLES = [
        'kepala_sekolah' => 'Kepala Sekolah',
        'admin_tu' => 'Admin TU (Kepala TU)',
        'staf_tu' => 'Staf Tata Usaha',
        'piket' => 'Petugas Piket',
    ];

    protected $fillable = [
        'name',
        'email',
        'nip',
        'jabatan',
        'role',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function incomingLetters(): HasMany
    {
        return $this->hasMany(IncomingLetter::class, 'created_by');
    }

    public function outgoingLetters(): HasMany
    {
        return $this->hasMany(OutgoingLetter::class, 'created_by');
    }

    public function officialTravels(): HasMany
    {
        return $this->hasMany(OfficialTravel::class, 'created_by');
    }

    public function generalLetters(): HasMany
    {
        return $this->hasMany(GeneralLetter::class, 'created_by');
    }

    public function dispositions(): HasMany
    {
        return $this->hasMany(Disposition::class);
    }

    public function bhpTransactions(): HasMany
    {
        return $this->hasMany(BhpTransaction::class);
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(BhpStockOpname::class);
    }
}
