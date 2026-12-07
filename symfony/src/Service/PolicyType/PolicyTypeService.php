<?php

namespace App\Service\PolicyType;

use App\Entity\PolicyType\PolicyType;
use App\Repository\PolicyType\PolicyTypeRepository;
use App\Service\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PolicyTypeService extends BaseService
{

    /**
     * @var PolicyTypeRepository
     */
    private PolicyTypeRepository $policyTypeRepository;

    /**
     * @param PolicyTypeRepository $policyTypeRepository
     */
    public function __construct(PolicyTypeRepository $policyTypeRepository)
    {
        $this->policyTypeRepository = $policyTypeRepository;
    }

    /**
     * @param array $data
     * @return PolicyType
     */
    public function createPolicyType(array $data): PolicyType
    {
        $this->checkRequiredFields($data, ['name', 'basePrice']);

        $policyType = new PolicyType();

        $policyType
            ->setName($data['name'])
            ->setDescription($data['description'] ?? null)
            ->setBasePrice($data['basePrice']);

        $this->policyTypeRepository->save($policyType);

        return $policyType;
    }

    /**
     * @param string $id
     * @param array $data
     * @return PolicyType
     */
    public function updatePolicyType(string $id, array $data): PolicyType
    {
        $policyType = $this->checkIfObjectExist($id);

        if (isset($data['name'])) {
            $policyType->setName($data['name']);
        }

        if (isset($data['description'])) {
            $policyType->setDescription($data['description']);
        }

        if (isset($data['basePrice'])) {
            $policyType->setBasePrice($data['basePrice']);
        }

        $this->policyTypeRepository->save($policyType);

        return $policyType;
    }

    /**
     * @param string $id
     * @return PolicyType
     */
    public function checkIfObjectExist(string $id): PolicyType
    {
        /** @var PolicyType $policyType */
        $policyType = $this->policyTypeRepository->findOneBy(['id' => $id]);

        if (empty($policyType)) {
            throw new NotFoundHttpException('Policy type not found');
        }

        return $policyType;
    }

    /**
     * @param PolicyType $policyType
     * @return void
     */
    public function deletePolicyType(PolicyType $policyType): void
    {
        $this->policyTypeRepository->delete($policyType);
    }

}
