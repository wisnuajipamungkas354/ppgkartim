<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'plain_password'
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function uangKas()
    {
        return $this->hasMany(UangKas::class);
    }

    public function userable()
    {
        return $this->morph();
    }

    public function getDaerahIdAttribute()
    {
        if ($this->userable_type === Daerah::class) {
            return $this->userable_id;
        }

        return null;
    }

    public function getDesaIdAttribute()
    {
        if ($this->userable_type === Desa::class) {
            return $this->userable_id;
        }

        return null;
    }

    public function getKelompokIdAttribute()
    {
        if ($this->userable_type === Kelompok::class) {
            return $this->userable_id;
        }

        return null;
    }
}
