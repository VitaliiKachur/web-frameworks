<?php

namespace App\Service\Policy;

use App\Entity\Policy\Policy;
use App\Repository\Policy\PolicyRepository;
use App\Service\Agent\AgentService;
use App\Service\BaseService;
use App\Service\Client\ClientService;
use App\Service\PolicyType\PolicyTypeService;
use DateTimeInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PolicyService extends BaseService
{

    /**
     * @var PolicyRepository
     */
    private PolicyRepository $policyRepository;

    /**
     * @var ClientService
     */
    private ClientService $clientService;

    /**
     * @var AgentService
     */
    private AgentService $agentService;

    /**
     * @var PolicyTypeService
     */
    private PolicyTypeService $policyTypeService;

    /**
     * @param PolicyRepository $policyRepository
     * @param ClientService $clientService
     * @param AgentService $agentService
     * @param PolicyTypeService $policyTypeService
     */
    public function __construct(
        PolicyRepository  $policyRepository,
        ClientService     $clientService,
        AgentService      $agentService,
        PolicyTypeService $policyTypeService
    ) {
        $this->policyRepository = $policyRepository;
        $this->clientService = $clientService;
        $this->agentService = $agentService;
        $this->policyTypeService = $policyTypeService;
    }

    /**
     * @param array $data
     * @return Policy
     */
    public function createPolicy(array $data): Policy
    {
        $this->checkRequiredFields($data, [
            'policyNumber',
            'clientId',
            'policyTypeId',
            'startDate',
            'endDate',
            'premium',
            'coverageAmount'
        ]);

        $policy = new Policy();

        $policy
            ->setPolicyNumber($data['policyNumber'])
            ->setClient($this->clientService->checkIfObjectExist($data['clientId']))
            ->setPolicyType($this->policyTypeService->checkIfObjectExist($data['policyTypeId']))
            ->setStartDate($this->parseDate($data['startDate'], 'startDate'))
            ->setEndDate($this->parseDate($data['endDate'], 'endDate'))
            ->setPremium($data['premium'])
            ->setCoverageAmount($data['coverageAmount']);

        if (isset($data['agentId'])) {
            $policy->setAgent($this->agentService->checkIfObjectExist($data['agentId']));
        }

        if (isset($data['status'])) {
            $policy->setStatus($data['status']);
        }

        $this->policyRepository->save($policy);

        return $policy;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Policy
     */
    public function updatePolicy(string $id, array $data): Policy
    {
        $policy = $this->checkIfObjectExist($id);

        if (isset($data['policyNumber'])) {
            $policy->setPolicyNumber($data['policyNumber']);
        }

        if (isset($data['clientId'])) {
            $policy->setClient($this->clientService->checkIfObjectExist($data['clientId']));
        }

        if (array_key_exists('agentId', $data)) {
            $policy->setAgent(
                $data['agentId'] !== null ? $this->agentService->checkIfObjectExist($data['agentId']) : null
            );
        }

        if (isset($data['policyTypeId'])) {
            $policy->setPolicyType($this->policyTypeService->checkIfObjectExist($data['policyTypeId']));
        }

        if (isset($data['startDate'])) {
            $policy->setStartDate($this->parseDate($data['startDate'], 'startDate'));
        }

        if (isset($data['endDate'])) {
            $policy->setEndDate($this->parseDate($data['endDate'], 'endDate'));
        }

        if (isset($data['premium'])) {
            $policy->setPremium($data['premium']);
        }

        if (isset($data['coverageAmount'])) {
            $policy->setCoverageAmount($data['coverageAmount']);
        }

        if (isset($data['status'])) {
            $policy->setStatus($data['status']);
        }

        $this->policyRepository->save($policy);

        return $policy;
    }

    /**
     * @param string $id
     * @return Policy
     */
    public function checkIfObjectExist(string $id): Policy
    {
        /** @var Policy $policy */
        $policy = $this->policyRepository->findOneBy(['id' => $id]);

        if (empty($policy)) {
            throw new NotFoundHttpException('Policy not found');
        }

        return $policy;
    }

    /**
     * @param Policy $policy
     * @return void
     */
    public function deletePolicy(Policy $policy): void
    {
        $this->policyRepository->delete($policy);
    }

    /**
     * Used by the cron command app:policies:expire.
     *
     * @param DateTimeInterface $today
     * @param bool $dryRun only find policies, do not change them
     * @return Policy[] policies that are (or would be) expired
     */
    public function expireOutdatedPolicies(DateTimeInterface $today, bool $dryRun = false): array
    {
        $policies = $this->policyRepository->findActiveEndedBefore($today);

        if (!$dryRun && !empty($policies)) {
            $this->policyRepository->expireActiveEndedBefore($today);
        }

        return $policies;
    }

}
