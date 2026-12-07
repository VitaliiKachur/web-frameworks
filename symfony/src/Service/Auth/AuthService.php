<?php

namespace App\Service\Auth;

use App\Entity\User\User;
use App\Repository\User\UserRepository;
use App\Service\BaseService;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthService extends BaseService
{

    public const MIN_PASSWORD_LENGTH = 8;

    /**
     * @var UserRepository
     */
    private UserRepository $userRepository;

    /**
     * @var UserPasswordHasherInterface
     */
    private UserPasswordHasherInterface $passwordHasher;

    /**
     * @param UserRepository $userRepository
     * @param UserPasswordHasherInterface $passwordHasher
     */
    public function __construct(UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher)
    {
        $this->userRepository = $userRepository;
        $this->passwordHasher = $passwordHasher;
    }

    /**
     * Public registration always creates a user with the lowest role (Client).
     *
     * @param array $data
     * @return User
     */
    public function registration(array $data): User
    {
        return $this->createUser($data, User::ROLE_CLIENT);
    }

    /**
     * @param array $data
     * @param string $role
     * @return User
     */
    public function createUser(array $data, string $role): User
    {
        $this->checkRequiredFields($data, ['email', 'password']);

        if (!is_string($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new BadRequestHttpException('Invalid email');
        }

        if (!is_string($data['password']) || mb_strlen($data['password']) < self::MIN_PASSWORD_LENGTH) {
            throw new BadRequestHttpException(
                'Password must be at least ' . self::MIN_PASSWORD_LENGTH . ' characters long'
            );
        }

        $this->checkRole($role);
        $this->checkIfEmailIsFree($data['email']);

        $user = new User();

        $user->setEmail($data['email']);
        $user->setRoles([$role]);
        $user->setPassword($this->passwordHasher->hashPassword($user, $data['password']));

        $this->userRepository->save($user);

        return $user;
    }

    /**
     * @param string $id
     * @param string|null $role
     * @return User
     */
    public function changeRole(string $id, ?string $role): User
    {
        $user = $this->checkIfObjectExist($id);

        $this->checkRole($role);

        $user->setRoles([$role]);

        $this->userRepository->save($user);

        return $user;
    }

    /**
     * @param string $id
     * @return User
     */
    public function checkIfObjectExist(string $id): User
    {
        /** @var User $user */
        $user = $this->userRepository->findOneBy(['id' => $id]);

        if (empty($user)) {
            throw new NotFoundHttpException('User not found');
        }

        return $user;
    }

    /**
     * @param User $user
     * @return void
     */
    public function deleteUser(User $user): void
    {
        $this->userRepository->delete($user);
    }

    /**
     * @param string|null $role
     * @return void
     */
    private function checkRole(?string $role): void
    {
        if (!in_array($role, User::ROLES, true)) {
            throw new BadRequestHttpException('Role must be one of: ' . implode(', ', User::ROLES));
        }
    }

    /**
     * @param string $email
     * @return void
     */
    private function checkIfEmailIsFree(string $email): void
    {
        $user = $this->userRepository->findOneBy(['email' => $email]);

        if ($user instanceof User) {
            throw new ConflictHttpException('This email is already registered');
        }
    }

}
