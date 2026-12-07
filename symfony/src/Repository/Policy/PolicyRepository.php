<?php

namespace App\Repository\Policy;

use App\Entity\Policy\Policy;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Policy>
 */
class PolicyRepository extends ServiceEntityRepository
{

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Policy::class);
    }

    /**
     * @param Policy $policy
     * @return Policy
     */
    public function persist(Policy $policy): Policy
    {
        $this->getEntityManager()->persist($policy);

        return $policy;
    }

    /**
     * @param Policy $policy
     * @param bool $isPersist
     * @return Policy
     */
    public function save(Policy $policy, bool $isPersist = true): Policy
    {
        if ($isPersist) {
            $this->persist($policy);
        }

        $this->getEntityManager()->flush();

        return $policy;
    }

    /**
     * @param Policy $policy
     * @return void
     */
    public function delete(Policy $policy): void
    {
        $this->getEntityManager()->remove($policy);
        $this->getEntityManager()->flush();
    }

}
