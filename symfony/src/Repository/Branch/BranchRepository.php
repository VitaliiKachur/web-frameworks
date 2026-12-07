<?php

namespace App\Repository\Branch;

use App\Entity\Branch\Branch;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<Branch>
 */
class BranchRepository extends BaseRepository
{

    public const FIELDS = [
        'id'      => ['id', self::TYPE_EQUAL],
        'name'    => ['name', self::TYPE_LIKE],
        'city'    => ['city', self::TYPE_LIKE],
        'address' => ['address', self::TYPE_LIKE],
        'phone'   => ['phone', self::TYPE_LIKE]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Branch::class);
    }

    /**
     * @param Branch $branch
     * @return Branch
     */
    public function persist(Branch $branch): Branch
    {
        $this->getEntityManager()->persist($branch);

        return $branch;
    }

    /**
     * @param Branch $branch
     * @param bool $isPersist
     * @return Branch
     */
    public function save(Branch $branch, bool $isPersist = true): Branch
    {
        if ($isPersist) {
            $this->persist($branch);
        }

        $this->getEntityManager()->flush();

        return $branch;
    }

    /**
     * @param Branch $branch
     * @return void
     */
    public function delete(Branch $branch): void
    {
        $this->getEntityManager()->remove($branch);
        $this->getEntityManager()->flush();
    }

}
