<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegisterModels extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users'; // Penting! arahkan ke tabel users

    protected $fillable = [
        'first_name',
        'last_name',
        'gender',
        'username',
        'email',
        'phone',
        'password',
        'role',
        'foto',
    ];
}
