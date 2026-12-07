<?php

namespace App\Controller\InsuredObject;

use App\Entity\InsuredObject\InsuredObject;
use App\Entity\User\User;
use App\Service\InsuredObject\InsuredObjectService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/insured-objects')]
final class InsuredObjectController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var InsuredObjectService
     */
    private InsuredObjectService $insuredObjectService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param InsuredObjectService $insuredObjectService
     */
    public function __construct(EntityManagerInterface $entityManager, InsuredObjectService $insuredObjectService)
    {
        $this->entityManager = $entityManager;
        $this->insuredObjectService = $insuredObjectService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_insured_objects', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getInsuredObjects(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $insuredObjects = $this->entityManager->getRepository(InsuredObject::class)->getItems($queryParams);

        return $this->json($insuredObjects, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_insured_object_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getInsuredObjectById(string $id): JsonResponse
    {
        $insuredObject = $this->insuredObjectService->checkIfObjectExist($id);

        return $this->json($insuredObject, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_insured_object', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function createInsuredObject(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $insuredObject = $this->insuredObjectService->createInsuredObject($requestData);

        return $this->json($insuredObject, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_insured_object_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updateInsuredObjectById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $insuredObject = $this->insuredObjectService->updateInsuredObject($id, $requestData);

        return $this->json($insuredObject, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_insured_object_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteInsuredObjectById(string $id): JsonResponse
    {
        $insuredObject = $this->insuredObjectService->checkIfObjectExist($id);

        $this->insuredObjectService->deleteInsuredObject($insuredObject);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
