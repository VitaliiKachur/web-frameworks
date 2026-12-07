<?php

namespace App\Service\Branch;

use App\Entity\Branch\Branch;
use App\Repository\Branch\BranchRepository;
use App\Service\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BranchService extends BaseService
{

    /**
     * @var BranchRepository
     */
    private BranchRepository $branchRepository;

    /**
     * @param BranchRepository $branchRepository
     */
    public function __construct(BranchRepository $branchRepository)
    {
        $this->branchRepository = $branchRepository;
    }

    /**
     * @param array $data
     * @return Branch
     */
    public function createBranch(array $data): Branch
    {
        $this->checkRequiredFields($data, ['name', 'city', 'address']);

        $branch = new Branch();

        $branch
            ->setName($data['name'])
            ->setCity($data['city'])
            ->setAddress($data['address'])
            ->setPhone($data['phone'] ?? null);

        $this->branchRepository->save($branch);

        return $branch;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Branch
     */
    public function updateBranch(string $id, array $data): Branch
    {
        $branch = $this->checkIfObjectExist($id);

        if (isset($data['name'])) {
            $branch->setName($data['name']);
        }

        if (isset($data['city'])) {
            $branch->setCity($data['city']);
        }

        if (isset($data['address'])) {
            $branch->setAddress($data['address']);
        }

        if (isset($data['phone'])) {
            $branch->setPhone($data['phone']);
        }

        $this->branchRepository->save($branch);

        return $branch;
    }

    /**
     * @param string $id
     * @return Branch
     */
    public function checkIfObjectExist(string $id): Branch
    {
        /** @var Branch $branch */
        $branch = $this->branchRepository->findOneBy(['id' => $id]);

        if (empty($branch)) {
            throw new NotFoundHttpException('Branch not found');
        }

        return $branch;
    }

    /**
     * @param Branch $branch
     * @return void
     */
    public function deleteBranch(Branch $branch): void
    {
        $this->branchRepository->delete($branch);
    }

}
