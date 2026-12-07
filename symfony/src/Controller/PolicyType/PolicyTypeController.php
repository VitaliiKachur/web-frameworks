<?php

namespace App\Controller\PolicyType;

use App\Entity\PolicyType\PolicyType;
use App\Entity\User\User;
use App\Service\PolicyType\PolicyTypeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/policy-types')]
final class PolicyTypeController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var PolicyTypeService
     */
    private PolicyTypeService $policyTypeService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param PolicyTypeService $policyTypeService
     */
    public function __construct(EntityManagerInterface $entityManager, PolicyTypeService $policyTypeService)
    {
        $this->entityManager = $entityManager;
        $this->policyTypeService = $policyTypeService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_policy_types', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPolicyTypes(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $policyTypes = $this->entityManager->getRepository(PolicyType::class)->getItems($queryParams);

        return $this->json($policyTypes, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_policy_type_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getPolicyTypeById(string $id): JsonResponse
    {
        $policyType = $this->policyTypeService->checkIfObjectExist($id);

        return $this->json($policyType, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_policy_type', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createPolicyType(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $policyType = $this->policyTypeService->createPolicyType($requestData);

        return $this->json($policyType, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_policy_type_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updatePolicyTypeById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $policyType = $this->policyTypeService->updatePolicyType($id, $requestData);

        return $this->json($policyType, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_policy_type_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deletePolicyTypeById(string $id): JsonResponse
    {
        $policyType = $this->policyTypeService->checkIfObjectExist($id);

        $this->policyTypeService->deletePolicyType($policyType);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
