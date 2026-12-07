<?php

namespace App\Repository\PolicyType;

use App\Entity\PolicyType\PolicyType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PolicyType>
 */
class PolicyTypeRepository extends ServiceEntityRepository
{

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PolicyType::class);
    }

    /**
     * @param PolicyType $policyType
     * @return PolicyType
     */
    public function persist(PolicyType $policyType): PolicyType
    {
        $this->getEntityManager()->persist($policyType);

        return $policyType;
    }

    /**
     * @param PolicyType $policyType
     * @param bool $isPersist
     * @return PolicyType
     */
    public function save(PolicyType $policyType, bool $isPersist = true): PolicyType
    {
        if ($isPersist) {
            $this->persist($policyType);
        }

        $this->getEntityManager()->flush();

        return $policyType;
    }

    /**
     * @param PolicyType $policyType
     * @return void
     */
    public function delete(PolicyType $policyType): void
    {
        $this->getEntityManager()->remove($policyType);
        $this->getEntityManager()->flush();
    }

}
