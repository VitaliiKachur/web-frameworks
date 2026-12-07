<?php

namespace App\Command;

use App\Entity\Policy\Policy;
use App\Service\Policy\PolicyService;
use DateTime;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Cron operation: run once a day, e.g. crontab
 * 0 1 * * * cd /path/to/symfony && php bin/console app:policies:expire >> var/log/cron.log 2>&1
 */
#[AsCommand(
    name: 'app:policies:expire',
    description: 'Marks active policies whose end date has passed as expired (run daily by cron)',
)]
class ExpirePoliciesCommand extends Command
{

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * @param PolicyService $policyService
     * @param LoggerInterface $logger
     */
    public function __construct(PolicyService $policyService, LoggerInterface $logger)
    {
        parent::__construct();

        $this->policyService = $policyService;
        $this->logger = $logger;
    }

    /**
     * @return void
     */
    protected function configure(): void
    {
        $this
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Only show policies that would be expired')
            ->addOption('date', null, InputOption::VALUE_REQUIRED, 'Check against this date instead of today (Y-m-d)');
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $dryRun = (bool) $input->getOption('dry-run');

        try {
            $today = new DateTime($input->getOption('date') ?? 'today');
        } catch (Exception) {
            $io->error('Invalid --date, expected format Y-m-d');

            return Command::INVALID;
        }

        $policies = $this->policyService->expireOutdatedPolicies($today, $dryRun);

        if (empty($policies)) {
            $io->success('No policies to expire on ' . $today->format('Y-m-d'));

            return Command::SUCCESS;
        }

        $io->table(
            ['ID', 'Number', 'End date'],
            array_map(fn (Policy $policy) => [
                $policy->getId(),
                $policy->getPolicyNumber(),
                $policy->getEndDate()?->format('Y-m-d')
            ], $policies)
        );

        if ($dryRun) {
            $io->note(sprintf('Dry run: %d policies would be expired', count($policies)));

            return Command::SUCCESS;
        }

        $this->logger->info('Policies expired by cron', [
            'count' => count($policies),
            'ids'   => array_map(fn (Policy $policy) => $policy->getId(), $policies)
        ]);

        $io->success(sprintf('%d policies marked as expired', count($policies)));

        return Command::SUCCESS;
    }

}
