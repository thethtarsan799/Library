<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use App\Validation\Validator;

class UserService
{
    private Validator $validator;
    private UserRepositoryInterface $repo;

    public function __construct(UserRepositoryInterface $repo, Validator $validator)
    {
        $this->repo = $repo;
        $this->validator = $validator;
    }

    public function register(array $data): array
    {
        // 1. Validate using model rules
        if (!$this->validator->validate($data, User::rules())) {
            return [
                'success' => false,
                'errors' => $this->validator->errors()
            ];
        }

        // 2. Business logic
        if ($this->repo->findByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'Email already exists'
            ];
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $this->repo->create($data);

        return [
            'success' => true,
            'message' => 'User registered successfully'
        ];
    }

    public function login(array $data): array
{
    // validate
    if (!$this->validator->validate($data, [
        'email' => [
            'required' => true,
            'email' => true
        ],
        'password' => [
            'required' => true
        ]
    ])) {

        return [
            'success' => false,
            'errors' => $this->validator->errors()
        ];
    }

    // find user
    $user = $this->repo->findByEmail($data['email']);

    // email not found
    if (!$user) {

        return [
            'success' => false,
            'errors' => [
                'email' => 'User not found'
            ]
        ];
    }

    // password check
    if (!password_verify($data['password'], $user['password'])) {

        return [
            'success' => false,
            'errors' => [
                'password' => 'Incorrect password'
            ]
        ];
    }

    // LOGIN SUCCESS
    return [
        'success' => true,
        'user' => [
            'user_id' => $user['user_id'] ?? $user['id'] ?? null,
            'id' => $user['user_id'] ?? $user['id'] ?? null,
            'username' => $user['username'] ?? ''
        ]
    ];
}

}

// class UserService
// {
//     private UserRepository $repo;
//     private UserValidator $validator;

//        /*< public function register(array $data): array
//     {
//         $errors = $this->validator->validateRegister($data);

//         if (!empty($errors)) {
//             return [
//                 'success' => false,
//                 'errors' => $errors
//             ];
//         }

//         // business logic (not controller)
//         $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

//         $this->repo->create($data);

//         return [
//             'success' => true
//         ];
//     }*/


//         public function register(array $data): array
//     {
//         // ⚠️ ဒီနေရာက ဒေတာဟောင်းတွေကို စစ်တဲ့ Validator အဟောင်းကြောင့် ပိတ်မိနေတာ ဖြစ်နိုင်ပါတယ်
//         // $errors = $this->validator->validateRegister($data);

//         // အီးမေးလ် ပွားနေခြင်း ရှိမရှိကို စနစ်တကျ ကြိုတင်စစ်ဆေးပါမယ်
//         if ($this->findByEmail($data['email']) !== null) {
//             return [
//                 'success' => false,
//                 'errors'  => ['email' => ['This email is already registered.']]
//             ];
//         }

//         // ပါတ်စ်ဝပ်ကို စိတ်ချရအောင် Hash လုပ်မယ်
//         $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

//         // ဒေတာဘေ့စ်ထဲသို့ သန့်ရှင်းစွာ သွင်းယူခြင်း
//         $inserted = $this->repo->create($data);

//         if (!$inserted) {
//             return [
//                 'success' => false,
//                 'errors'  => ['general' => ['Database insertion failed.']]
//             ];
//         }

//         return [
//             'success' => true
//         ];
//     }

//     public function login(array $data): array
//     {
//         $errors = $this->validator->validateLogin($data);

//         if (!empty($errors)) {
//             return [
//                 'success' => false,
//                 'errors' => $errors
//             ];
//         }

//         $user = $this->repo->findByEmail($data['email']);

//     if (!$user) {
//         return [
//             'success' => false,
//             'errors' => ['email' => 'User not found']
//         ];
//     }

//     // 3. verify password
//     if (!password_verify($data['password'], $user['password'])) {
//         return [
//             'success' => false,
//             'errors' => ['password' => 'Incorrect password']
//         ];
//     }

//     return [
//         'success' => true,
//         'user' => $user
//     ];
// }

//     public function __construct(UserRepository $repo, UserValidator $validator)
//     {
//         $this->repo = $repo;
//            $this->validator = $validator;
//     }

//     public function getUsers(): array
//     {
//         return $this->repo->getAll();
//     }

//     public function getUser(int $id): ?array
//     {
//         return $this->repo->getById($id);
//     }

//     public function findByEmail(string $email): ?array
//     {
//         return $this->repo->findByEmail($email);
//     }

//     public function createUser(array $data): bool
//     {
//         if (empty($data['email']) || $this->findByEmail($data['email']) !== null) {
//             return false;
//         }

//         $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

//         return $this->repo->create($data);
//     }

//     public function updateUser(int $id, array $data): bool
//     {
//         if (isset($data['password'])) {
//             $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
//         }

//         return $this->repo->update($id, $data);
//     }

//     public function deleteUser(int $id): bool
//     {
//         return $this->repo->delete($id);
//     }
// }