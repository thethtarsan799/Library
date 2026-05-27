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
            'username' => [
                'required' => true,
                'min' => 3,
                'max' => 50,
            ],
            'email' => [
                'required' => true,
                'email' => true,
                'max' => 100,
            ],
            'password' => [
                'required' => true,
                'min' => 6,
            ],
        ];
    }
}