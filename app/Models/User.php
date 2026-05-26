<?php

namespace App\Models;

class User
{
    public int $user_id;
    public string $username;
    public string $email;
    public string $password;

     // ✅ STEP 6: validation rules go here
    public static function rules(): array
    {
        return [
            'username' => 'required|min:3',
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ];
    }

    public static function loginRules(): array
{
    return [
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ];
}
}