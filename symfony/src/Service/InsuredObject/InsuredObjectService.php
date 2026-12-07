<?php

namespace App\Service\InsuredObject;

use App\Entity\InsuredObject\InsuredObject;
use App\Repository\InsuredObject\InsuredObjectRepository;
use App\Service\BaseService;
use App\Service\Policy\PolicyService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class InsuredObjectService extends BaseService
{

    /**
     * @var InsuredObjectRepository
     */
    private InsuredObjectRepository $insuredObjectRepository;

    /**
     * @var PolicyService
     */
    private PolicyService $policyService;

    /**
     * @param InsuredObjectRepository $insuredObjectRepository
     * @param PolicyService $policyService
     */
    public function __construct(InsuredObjectRepository $insuredObjectRepository, PolicyService $policyService)
    {
        $this->insuredObjectRepository = $insuredObjectRepository;
        $this->policyService = $policyService;
    }

    /**
     * @param array $data
     * @return InsuredObject
     */
    public function createInsuredObject(array $data): InsuredObject
    {
        $this->checkRequiredFields($data, ['policyId', 'type', 'description', 'estimatedValue']);

        $insuredObject = new InsuredObject();

        $insuredObject
            ->setPolicy($this->policyService->checkIfObjectExist($data['policyId']))
            ->setType($this->checkAllowedValue($data['type'], InsuredObject::TYPES, 'type'))
            ->setDescription($data['description'])
            ->setIdentifier($data['identifier'] ?? null)
            ->setEstimatedValue($this->checkNumber($data['estimatedValue'], 'estimatedValue'));

        $this->insuredObjectRepository->save($insuredObject);

        return $insuredObject;
    }

    /**
     * @param string $id
     * @param array $data
     * @return InsuredObject
     */
    public function updateInsuredObject(string $id, array $data): InsuredObject
    {
        $insuredObject = $this->checkIfObjectExist($id);

        if (isset($data['policyId'])) {
            $insuredObject->setPolicy($this->policyService->checkIfObjectExist($data['policyId']));
        }

        if (isset($data['type'])) {
            $insuredObject->setType($this->checkAllowedValue($data['type'], InsuredObject::TYPES, 'type'));
        }

        if (isset($data['description'])) {
            $insuredObject->setDescription($data['description']);
        }

        if (isset($data['identifier'])) {
            $insuredObject->setIdentifier($data['identifier']);
        }

        if (isset($data['estimatedValue'])) {
            $insuredObject->setEstimatedValue($this->checkNumber($data['estimatedValue'], 'estimatedValue'));
        }

        $this->insuredObjectRepository->save($insuredObject);

        return $insuredObject;
    }

    /**
     * @param string $id
     * @return InsuredObject
     */
    public function checkIfObjectExist(string $id): InsuredObject
    {
        /** @var InsuredObject $insuredObject */
        $insuredObject = $this->insuredObjectRepository->findOneBy(['id' => $id]);

        if (empty($insuredObject)) {
            throw new NotFoundHttpException('Insured object not found');
        }

        return $insuredObject;
    }

    /**
     * @param InsuredObject $insuredObject
     * @return void
     */
    public function deleteInsuredObject(InsuredObject $insuredObject): void
    {
        $this->insuredObjectRepository->delete($insuredObject);
    }

}
