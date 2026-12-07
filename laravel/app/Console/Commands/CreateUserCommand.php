<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Console\Command;
use Illuminate\Validation\ValidationException;

class CreateUserCommand extends Command
{

    /**
     * @var string
     */
    protected $signature = 'app:create-user {email} {password} {role=client} {--name=}';

    /**
     * @var string
     */
    protected $description = 'Creates a user with the given role (client, manager, admin)';

    /**
     * @param UserService $userService
     * @return int
     */
    public function handle(UserService $userService): int
    {
        $email = $this->argument('email');

        try {
            $user = $userService->createUser([
                'name'     => $this->option('name') ?? strstr($email, '@', true),
                'email'    => $email,
                'password' => $this->argument('password'),
            ], $this->argument('role'));
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                $this->error(implode(' ', $messages));
            }

            return self::FAILURE;
        }

        /** @var User $user */
        $this->info(sprintf('User %s created with role %s', $user->email, $user->role));

        return self::SUCCESS;
    }

}
