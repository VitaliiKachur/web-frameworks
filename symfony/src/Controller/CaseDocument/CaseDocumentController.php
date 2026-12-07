<?php

namespace App\Controller\CaseDocument;

use App\Entity\CaseDocument\CaseDocument;
use App\Entity\User\User;
use App\Service\CaseDocument\CaseDocumentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/case-documents')]
final class CaseDocumentController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var CaseDocumentService
     */
    private CaseDocumentService $caseDocumentService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param CaseDocumentService $caseDocumentService
     */
    public function __construct(EntityManagerInterface $entityManager, CaseDocumentService $caseDocumentService)
    {
        $this->entityManager = $entityManager;
        $this->caseDocumentService = $caseDocumentService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_case_documents', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getCaseDocuments(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $caseDocuments = $this->entityManager->getRepository(CaseDocument::class)->getItems($queryParams);

        return $this->json($caseDocuments, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_case_document_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function getCaseDocumentById(string $id): JsonResponse
    {
        $caseDocument = $this->caseDocumentService->checkIfObjectExist($id);

        return $this->json($caseDocument, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_case_document', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_CLIENT)]
    public function createCaseDocument(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $caseDocument = $this->caseDocumentService->createCaseDocument($requestData);

        return $this->json($caseDocument, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_case_document_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updateCaseDocumentById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $caseDocument = $this->caseDocumentService->updateCaseDocument($id, $requestData);

        return $this->json($caseDocument, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_case_document_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteCaseDocumentById(string $id): JsonResponse
    {
        $caseDocument = $this->caseDocumentService->checkIfObjectExist($id);

        $this->caseDocumentService->deleteCaseDocument($caseDocument);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
