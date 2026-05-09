<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Baris Sanctum dihapus agar tidak error

class User extends Authenticatable
{
    use HasFactory, Notifiable; // HasApiTokens dihapus dari sini

    /**
     * Kolom yang boleh diisi (Mass Assignment).
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Helper untuk cek role.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}