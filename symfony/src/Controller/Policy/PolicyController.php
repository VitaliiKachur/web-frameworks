<?php

namespace App\Controller\Policy;

use App\Entity\Policy\Policy;
use App\Entity\User\User;
use App\Service\Policy\PolicyService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/policies')]
final class PolicyController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param PolicyService $policyService
     */
    public function __construct(EntityManagerInterface $entityManager, PolicyService $policyService)
    {
        $this->entityManager = $entityManager;
        $this->policyService = $policyService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_policies', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPolicies(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $policies = $this->entityManager->getRepository(Policy::class)->getItems($queryParams);

        return $this->json($policies, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_policy_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPolicyById(string $id): JsonResponse
    {
        $policy = $this->policyService->checkIfObjectExist($id);

        return $this->json($policy, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_policy', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function createPolicy(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $policy = $this->policyService->createPolicy($requestData);

        return $this->json($policy, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_policy_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updatePolicyById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $policy = $this->policyService->updatePolicy($id, $requestData);

        return $this->json($policy, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_policy_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deletePolicyById(string $id): JsonResponse
    {
        $policy = $this->policyService->checkIfObjectExist($id);

        $this->policyService->deletePolicy($policy);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
