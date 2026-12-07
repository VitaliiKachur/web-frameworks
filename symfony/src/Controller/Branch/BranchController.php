<?php

namespace App\Controller\Branch;

use App\Entity\Branch\Branch;
use App\Entity\User\User;
use App\Service\Branch\BranchService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/branches')]
final class BranchController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var BranchService
     */
    private BranchService $branchService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param BranchService $branchService
     */
    public function __construct(EntityManagerInterface $entityManager, BranchService $branchService)
    {
        $this->entityManager = $entityManager;
        $this->branchService = $branchService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_branches', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getBranches(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $branches = $this->entityManager->getRepository(Branch::class)->getItems($queryParams);

        return $this->json($branches, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_branch_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getBranchById(string $id): JsonResponse
    {
        $branch = $this->branchService->checkIfObjectExist($id);

        return $this->json($branch, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_branch', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function createBranch(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $branch = $this->branchService->createBranch($requestData);

        return $this->json($branch, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_branch_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function updateBranchById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $branch = $this->branchService->updateBranch($id, $requestData);

        return $this->json($branch, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_branch_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteBranchById(string $id): JsonResponse
    {
        $branch = $this->branchService->checkIfObjectExist($id);

        $this->branchService->deleteBranch($branch);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
