<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',       // bisa tetap name atau rename jadi nama_lengkap nanti
        'email',
        'password',
        'role',       // Tambah role
        'status',     // Tambah status
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Helper functions (opsional)
     */
    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isPetugas()
    {
        return $this->role === 'Petugas';
    }

    public function isAnggota()
    {
        return $this->role === 'Anggota';
    }
}
