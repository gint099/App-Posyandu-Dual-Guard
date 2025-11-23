<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // Penting!
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin'; // Mendefinisikan guard spesifik

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
