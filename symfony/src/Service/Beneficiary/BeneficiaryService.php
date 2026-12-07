<?php

namespace App\Service\Beneficiary;

use App\Entity\Beneficiary\Beneficiary;
use App\Entity\Policy\Policy;
use App\Repository\Beneficiary\BeneficiaryRepository;
use App\Service\BaseService;
use App\Service\Policy\PolicyService;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BeneficiaryService extends BaseService
{

    public const MAX_TOTAL_SHARE = 100;

    /**
     * @var BeneficiaryRepository
     */
    private BeneficiaryRepository $beneficiaryRepository;

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @param BeneficiaryRepository $beneficiaryRepository
     * @param PolicyService $policyService
     */
    public function __construct(BeneficiaryRepository $beneficiaryRepository, PolicyService $policyService)
    {
        $this->beneficiaryRepository = $beneficiaryRepository;
        $this->policyService = $policyService;
    }

    /**
     * @param array $data
     * @return Beneficiary
     */
    public function createBeneficiary(array $data): Beneficiary
    {
        $this->checkRequiredFields($data, ['policyId', 'firstName', 'lastName', 'relationship', 'sharePercent']);

        $policy = $this->policyService->checkIfObjectExist($data['policyId']);
        $sharePercent = $this->checkNumber($data['sharePercent'], 'sharePercent', 0.01, self::MAX_TOTAL_SHARE);

        $this->checkTotalShare($policy, $sharePercent);

        $beneficiary = new Beneficiary();

        $beneficiary
            ->setPolicy($policy)
            ->setFirstName($data['firstName'])
            ->setLastName($data['lastName'])
            ->setRelationship($data['relationship'])
            ->setSharePercent($sharePercent);

        $this->beneficiaryRepository->save($beneficiary);

        return $beneficiary;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Beneficiary
     */
    public function updateBeneficiary(string $id, array $data): Beneficiary
    {
        $beneficiary = $this->checkIfObjectExist($id);

        $policy = isset($data['policyId'])
            ? $this->policyService->checkIfObjectExist($data['policyId'])
            : $beneficiary->getPolicy();

        $sharePercent = isset($data['sharePercent'])
            ? $this->checkNumber($data['sharePercent'], 'sharePercent', 0.01, self::MAX_TOTAL_SHARE)
            : $beneficiary->getSharePercent();

        $this->checkTotalShare($policy, $sharePercent, $beneficiary);

        $beneficiary
            ->setPolicy($policy)
            ->setSharePercent($sharePercent);

        if (isset($data['firstName'])) {
            $beneficiary->setFirstName($data['firstName']);
        }

        if (isset($data['lastName'])) {
            $beneficiary->setLastName($data['lastName']);
        }

        if (isset($data['relationship'])) {
            $beneficiary->setRelationship($data['relationship']);
        }

        $this->beneficiaryRepository->save($beneficiary);

        return $beneficiary;
    }

    /**
     * @param string $id
     * @return Beneficiary
     */
    public function checkIfObjectExist(string $id): Beneficiary
    {
        /** @var Beneficiary $beneficiary */
        $beneficiary = $this->beneficiaryRepository->findOneBy(['id' => $id]);

        if (empty($beneficiary)) {
            throw new NotFoundHttpException('Beneficiary not found');
        }

        return $beneficiary;
    }

    /**
     * @param Beneficiary $beneficiary
     * @return void
     */
    public function deleteBeneficiary(Beneficiary $beneficiary): void
    {
        $this->beneficiaryRepository->delete($beneficiary);
    }

    /**
     * The sum of shares of all beneficiaries of one policy can't exceed 100%.
     *
     * @param Policy $policy
     * @param string $sharePercent
     * @param Beneficiary|null $current beneficiary being updated (its old share is not counted)
     * @return void
     */
    private function checkTotalShare(Policy $policy, string $sharePercent, ?Beneficiary $current = null): void
    {
        $total = (float) $sharePercent;

        foreach ($this->beneficiaryRepository->findBy(['policy' => $policy]) as $beneficiary) {
            if ($beneficiary !== $current) {
                $total += (float) $beneficiary->getSharePercent();
            }
        }

        if ($total > self::MAX_TOTAL_SHARE) {
            throw new BadRequestHttpException(
                'Total share of beneficiaries of the policy can\'t exceed ' . self::MAX_TOTAL_SHARE . '%'
            );
        }
    }

}
