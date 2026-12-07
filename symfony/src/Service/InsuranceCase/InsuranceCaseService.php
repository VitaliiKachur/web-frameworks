<?php

namespace App\Service\InsuranceCase;

use App\Entity\InsuranceCase\InsuranceCase;
use App\Repository\InsuranceCase\InsuranceCaseRepository;
use App\Service\BaseService;
use App\Service\Policy\PolicyService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class InsuranceCaseService extends BaseService
{

    /**
     * @var InsuranceCaseRepository
     */
    private InsuranceCaseRepository $insuranceCaseRepository;

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @param InsuranceCaseRepository $insuranceCaseRepository
     * @param PolicyService $policyService
     */
    public function __construct(InsuranceCaseRepository $insuranceCaseRepository, PolicyService $policyService)
    {
        $this->insuranceCaseRepository = $insuranceCaseRepository;
        $this->policyService = $policyService;
    }

    /**
     * @param array $data
     * @return InsuranceCase
     */
    public function createInsuranceCase(array $data): InsuranceCase
    {
        $this->checkRequiredFields($data, ['policyId', 'caseDate', 'description', 'claimAmount']);

        $insuranceCase = new InsuranceCase();

        $insuranceCase
            ->setPolicy($this->policyService->checkIfObjectExist($data['policyId']))
            ->setCaseDate($this->parseDate($data['caseDate'], 'caseDate'))
            ->setDescription($data['description'])
            ->setClaimAmount($data['claimAmount'])
            ->setPayoutAmount($data['payoutAmount'] ?? null);

        if (isset($data['status'])) {
            $insuranceCase->setStatus($data['status']);
        }

        $this->insuranceCaseRepository->save($insuranceCase);

        return $insuranceCase;
    }

    /**
     * @param string $id
     * @param array $data
     * @return InsuranceCase
     */
    public function updateInsuranceCase(string $id, array $data): InsuranceCase
    {
        $insuranceCase = $this->checkIfObjectExist($id);

        if (isset($data['policyId'])) {
            $insuranceCase->setPolicy($this->policyService->checkIfObjectExist($data['policyId']));
        }

        if (isset($data['caseDate'])) {
            $insuranceCase->setCaseDate($this->parseDate($data['caseDate'], 'caseDate'));
        }

        if (isset($data['description'])) {
            $insuranceCase->setDescription($data['description']);
        }

        if (isset($data['claimAmount'])) {
            $insuranceCase->setClaimAmount($data['claimAmount']);
        }

        if (isset($data['payoutAmount'])) {
            $insuranceCase->setPayoutAmount($data['payoutAmount']);
        }

        if (isset($data['status'])) {
            $insuranceCase->setStatus($data['status']);
        }

        $this->insuranceCaseRepository->save($insuranceCase);

        return $insuranceCase;
    }

    /**
     * @param string $id
     * @return InsuranceCase
     */
    public function checkIfObjectExist(string $id): InsuranceCase
    {
        /** @var InsuranceCase $insuranceCase */
        $insuranceCase = $this->insuranceCaseRepository->findOneBy(['id' => $id]);

        if (empty($insuranceCase)) {
            throw new NotFoundHttpException('Insurance case not found');
        }

        return $insuranceCase;
    }

    /**
     * @param InsuranceCase $insuranceCase
     * @return void
     */
    public function deleteInsuranceCase(InsuranceCase $insuranceCase): void
    {
        $this->insuranceCaseRepository->delete($insuranceCase);
    }

}
