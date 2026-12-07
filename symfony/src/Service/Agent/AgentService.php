<?php

namespace App\Service\Agent;

use App\Entity\Agent\Agent;
use App\Repository\Agent\AgentRepository;
use App\Service\BaseService;
use App\Service\Branch\BranchService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AgentService extends BaseService
{

    /**
     * @var AgentRepository
     */
    private AgentRepository $agentRepository;

    /**
     * @var BranchService
     */
    private BranchService $branchService;

    /**
     * @param AgentRepository $agentRepository
     * @param BranchService $branchService
     */
    public function __construct(AgentRepository $agentRepository, BranchService $branchService)
    {
        $this->agentRepository = $agentRepository;
        $this->branchService = $branchService;
    }

    /**
     * @param array $data
     * @return Agent
     */
    public function createAgent(array $data): Agent
    {
        $this->checkRequiredFields($data, ['firstName', 'lastName', 'email']);

        $agent = new Agent();

        $agent
            ->setFirstName($data['firstName'])
            ->setLastName($data['lastName'])
            ->setEmail($data['email'])
            ->setPhone($data['phone'] ?? null);

        if (isset($data['branchId'])) {
            $agent->setBranch($this->branchService->checkIfObjectExist($data['branchId']));
        }

        $this->agentRepository->save($agent);

        return $agent;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Agent
     */
    public function updateAgent(string $id, array $data): Agent
    {
        $agent = $this->checkIfObjectExist($id);

        if (isset($data['firstName'])) {
            $agent->setFirstName($data['firstName']);
        }

        if (isset($data['lastName'])) {
            $agent->setLastName($data['lastName']);
        }

        if (isset($data['email'])) {
            $agent->setEmail($data['email']);
        }

        if (isset($data['phone'])) {
            $agent->setPhone($data['phone']);
        }

        if (array_key_exists('branchId', $data)) {
            $agent->setBranch(
                $data['branchId'] !== null ? $this->branchService->checkIfObjectExist($data['branchId']) : null
            );
        }

        $this->agentRepository->save($agent);

        return $agent;
    }

    /**
     * @param string $id
     * @return Agent
     */
    public function checkIfObjectExist(string $id): Agent
    {
        /** @var Agent $agent */
        $agent = $this->agentRepository->findOneBy(['id' => $id]);

        if (empty($agent)) {
            throw new NotFoundHttpException('Agent not found');
        }

        return $agent;
    }

    /**
     * @param Agent $agent
     * @return void
     */
    public function deleteAgent(Agent $agent): void
    {
        $this->agentRepository->delete($agent);
    }

}
