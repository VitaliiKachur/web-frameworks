<?php

namespace App\Controller\InsuranceCase;

use App\Entity\InsuranceCase\InsuranceCase;
use App\Entity\User\User;
use App\Service\InsuranceCase\InsuranceCaseService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/insurance-cases')]
final class InsuranceCaseController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var InsuranceCaseService
     */
    private InsuranceCaseService $insuranceCaseService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param InsuranceCaseService $insuranceCaseService
     */
    public function __construct(EntityManagerInterface $entityManager, InsuranceCaseService $insuranceCaseService)
    {
        $this->entityManager = $entityManager;
        $this->insuranceCaseService = $insuranceCaseService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_insurance_cases', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getInsuranceCases(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $insuranceCases = $this->entityManager->getRepository(InsuranceCase::class)->getItems($queryParams);

        return $this->json($insuranceCases, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_insurance_case_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getInsuranceCaseById(string $id): JsonResponse
    {
        $insuranceCase = $this->insuranceCaseService->checkIfObjectExist($id);

        return $this->json($insuranceCase, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_insurance_case', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function createInsuranceCase(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $insuranceCase = $this->insuranceCaseService->createInsuranceCase($requestData);

        return $this->json($insuranceCase, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_insurance_case_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updateInsuranceCaseById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $insuranceCase = $this->insuranceCaseService->updateInsuranceCase($id, $requestData);

        return $this->json($insuranceCase, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_insurance_case_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteInsuranceCaseById(string $id): JsonResponse
    {
        $insuranceCase = $this->insuranceCaseService->checkIfObjectExist($id);

        $this->insuranceCaseService->deleteInsuranceCase($insuranceCase);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
