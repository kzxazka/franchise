<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'franchisee_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cek apakah role == admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Cek apakah role == franchisee
    public function isFranchisee()
    {
        return $this->role === 'franchisee';
    }
}
