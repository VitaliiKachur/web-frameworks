<?php

namespace App\Controller\Beneficiary;

use App\Entity\Beneficiary\Beneficiary;
use App\Entity\User\User;
use App\Service\Beneficiary\BeneficiaryService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/beneficiaries')]
final class BeneficiaryController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var BeneficiaryService
     */
    private BeneficiaryService $beneficiaryService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param BeneficiaryService $beneficiaryService
     */
    public function __construct(EntityManagerInterface $entityManager, BeneficiaryService $beneficiaryService)
    {
        $this->entityManager = $entityManager;
        $this->beneficiaryService = $beneficiaryService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_beneficiaries', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getBeneficiaries(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $beneficiaries = $this->entityManager->getRepository(Beneficiary::class)->getItems($queryParams);

        return $this->json($beneficiaries, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_beneficiary_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getBeneficiaryById(string $id): JsonResponse
    {
        $beneficiary = $this->beneficiaryService->checkIfObjectExist($id);

        return $this->json($beneficiary, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_beneficiary', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function createBeneficiary(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $beneficiary = $this->beneficiaryService->createBeneficiary($requestData);

        return $this->json($beneficiary, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_beneficiary_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updateBeneficiaryById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $beneficiary = $this->beneficiaryService->updateBeneficiary($id, $requestData);

        return $this->json($beneficiary, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_beneficiary_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteBeneficiaryById(string $id): JsonResponse
    {
        $beneficiary = $this->beneficiaryService->checkIfObjectExist($id);

        $this->beneficiaryService->deleteBeneficiary($beneficiary);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
