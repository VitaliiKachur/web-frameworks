<?php

namespace App\Command;

use App\Entity\User\User;
use App\Service\Auth\AuthService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Throwable;

#[AsCommand(
    name: 'app:create-user',
    description: 'Creates a user with the given role (ROLE_CLIENT, ROLE_MANAGER, ROLE_ADMIN)',
)]
class CreateUserCommand extends Command
{

    /**
     * @var AuthService
     */
    private AuthService $authService;

    /**
     * @param AuthService $authService
     */
    public function __construct(AuthService $authService)
    {
        parent::__construct();

        $this->authService = $authService;
    }

    /**
     * @return void
     */
    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, 'User email')
            ->addArgument('password', InputArgument::REQUIRED, 'User password')
            ->addArgument('role', InputArgument::OPTIONAL, 'User role', User::ROLE_CLIENT);
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        try {
            $user = $this->authService->createUser(
                [
                    'email'    => $input->getArgument('email'),
                    'password' => $input->getArgument('password')
                ],
                $input->getArgument('role')
            );
        } catch (Throwable $exception) {
            $io->error($exception->getMessage());

            return Command::FAILURE;
        }

        $io->success(sprintf('User %s created with role %s', $user->getEmail(), $user->getMainRole()));

        return Command::SUCCESS;
    }

}
