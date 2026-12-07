<?php

namespace App\Controller\Agent;

use App\Entity\Agent\Agent;
use App\Entity\User\User;
use App\Service\Agent\AgentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/agents')]
final class AgentController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var AgentService
     */
    private AgentService $agentService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param AgentService $agentService
     */
    public function __construct(EntityManagerInterface $entityManager, AgentService $agentService)
    {
        $this->entityManager = $entityManager;
        $this->agentService = $agentService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_agents', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getAgents(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $agents = $this->entityManager->getRepository(Agent::class)->getItems($queryParams);

        return $this->json($agents, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_agent_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getAgentById(string $id): JsonResponse
    {
        $agent = $this->agentService->checkIfObjectExist($id);

        return $this->json($agent, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_agent', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createAgent(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $agent = $this->agentService->createAgent($requestData);

        return $this->json($agent, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_agent_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updateAgentById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $agent = $this->agentService->updateAgent($id, $requestData);

        return $this->json($agent, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_agent_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteAgentById(string $id): JsonResponse
    {
        $agent = $this->agentService->checkIfObjectExist($id);

        $this->agentService->deleteAgent($agent);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
