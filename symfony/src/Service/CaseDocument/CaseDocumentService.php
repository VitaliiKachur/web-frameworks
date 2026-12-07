<?php

namespace App\Service\CaseDocument;

use App\Entity\CaseDocument\CaseDocument;
use App\Repository\CaseDocument\CaseDocumentRepository;
use App\Service\BaseService;
use App\Service\InsuranceCase\InsuranceCaseService;
use DateTime;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CaseDocumentService extends BaseService
{

    /**
     * @var CaseDocumentRepository
     */
    private CaseDocumentRepository $caseDocumentRepository;

    /**
     * @var InsuranceCaseService
     */
    private InsuranceCaseService $insuranceCaseService;

    /**
     * @param CaseDocumentRepository $caseDocumentRepository
     * @param InsuranceCaseService $insuranceCaseService
     */
    public function __construct(
        CaseDocumentRepository $caseDocumentRepository,
        InsuranceCaseService   $insuranceCaseService
    ) {
        $this->caseDocumentRepository = $caseDocumentRepository;
        $this->insuranceCaseService = $insuranceCaseService;
    }

    /**
     * @param array $data
     * @return CaseDocument
     */
    public function createCaseDocument(array $data): CaseDocument
    {
        $this->checkRequiredFields($data, ['insuranceCaseId', 'title', 'documentType', 'fileUrl']);

        $caseDocument = new CaseDocument();

        $caseDocument
            ->setInsuranceCase($this->insuranceCaseService->checkIfObjectExist($data['insuranceCaseId']))
            ->setTitle($data['title'])
            ->setDocumentType($this->checkAllowedValue($data['documentType'], CaseDocument::TYPES, 'documentType'))
            ->setFileUrl($this->checkUrl($data['fileUrl']))
            ->setUploadedAt(new DateTime());

        $this->caseDocumentRepository->save($caseDocument);

        return $caseDocument;
    }

    /**
     * @param string $id
     * @param array $data
     * @return CaseDocument
     */
    public function updateCaseDocument(string $id, array $data): CaseDocument
    {
        $caseDocument = $this->checkIfObjectExist($id);

        if (isset($data['insuranceCaseId'])) {
            $caseDocument->setInsuranceCase($this->insuranceCaseService->checkIfObjectExist($data['insuranceCaseId']));
        }

        if (isset($data['title'])) {
            $caseDocument->setTitle($data['title']);
        }

        if (isset($data['documentType'])) {
            $caseDocument->setDocumentType(
                $this->checkAllowedValue($data['documentType'], CaseDocument::TYPES, 'documentType')
            );
        }

        if (isset($data['fileUrl'])) {
            $caseDocument->setFileUrl($this->checkUrl($data['fileUrl']));
        }

        $this->caseDocumentRepository->save($caseDocument);

        return $caseDocument;
    }

    /**
     * @param string $id
     * @return CaseDocument
     */
    public function checkIfObjectExist(string $id): CaseDocument
    {
        /** @var CaseDocument $caseDocument */
        $caseDocument = $this->caseDocumentRepository->findOneBy(['id' => $id]);

        if (empty($caseDocument)) {
            throw new NotFoundHttpException('Case document not found');
        }

        return $caseDocument;
    }

    /**
     * @param CaseDocument $caseDocument
     * @return void
     */
    public function deleteCaseDocument(CaseDocument $caseDocument): void
    {
        $this->caseDocumentRepository->delete($caseDocument);
    }

    /**
     * @param mixed $url
     * @return string
     */
    private function checkUrl(mixed $url): string
    {
        if (!is_string($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            throw new BadRequestHttpException('Field fileUrl must be a valid URL');
        }

        return $url;
    }

}
