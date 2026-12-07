<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserService
{

    /**
     * @param array $data
     * @param string $role
     * @return User
     */
    public function createUser(array $data, string $role = User::ROLE_CLIENT): User
    {
        $data['role'] = $role;

        $data = Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
        ])->validate();

        return DB::transaction(function () use ($data) {
            $user = new User();

            $user->fill($data);
            $user->role = $data['role'];

            $user->save();

            return $user->refresh();
        });
    }

    /**
     * @param User $user
     * @param mixed $role
     * @return User
     */
    public function changeRole(User $user, mixed $role): User
    {
        Validator::make(['role' => $role], [
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ])->validate();

        $user->role = $role;

        $user->save();

        return $user;
    }

}
