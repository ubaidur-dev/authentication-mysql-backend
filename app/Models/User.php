<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    // Chaukidar list: Jin columns mein form se direct data bhej sakte hain
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Hum ne custom role column ko yahan ijazat de di
    ];

    // Password ko secure (hidden) rakhne ke liye
    protected $hidden = [
        'password',
        'remember_token',
    ];
}