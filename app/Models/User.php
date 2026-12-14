<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'avatar',
        'gender',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Helper check apakah user adalah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class)->orderByDesc('is_default')->orderByDesc('id');
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name ?: 'U', 0, 1));
    }

    /** Kelengkapan profil (persen) dan daftar yang belum diisi */
    public function profileCompletion(): array
    {
        $checks = [
            'Nama'          => (bool) $this->name,
            'Nomor HP'      => (bool) $this->phone,
            'Alamat'        => $this->addresses()->exists(),
            'Foto profil'   => (bool) $this->avatar,
            'Tanggal lahir' => (bool) $this->birth_date,
        ];
        $done = count(array_filter($checks));
        return [
            'percent' => (int) round($done / count($checks) * 100),
            'missing' => array_keys(array_filter($checks, fn ($v) => !$v)),
        ];
    }
}
