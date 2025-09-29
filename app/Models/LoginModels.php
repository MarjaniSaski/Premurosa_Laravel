<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginModels extends Model
{
    public static function users()
    {
        return [
            [
                'id' => 1,
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
            ],
            [
                'id' => 2,
                'username' => 'buyer',
                'password' => password_hash('buyer123', PASSWORD_DEFAULT),
                'role' => 'buyer',
            ],
        ];
    }

    public static function findUser($username, $role)
    {
        foreach (self::users() as $user) {
            if ($user['username'] === $username && $user['role'] === $role) {
                return $user;
            }
        }
        return null;
    }
}

