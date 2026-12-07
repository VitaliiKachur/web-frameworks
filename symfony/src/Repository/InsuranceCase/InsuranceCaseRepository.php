<?php

namespace App\Repository\InsuranceCase;

use App\Entity\InsuranceCase\InsuranceCase;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InsuranceCase>
 */
class InsuranceCaseRepository extends ServiceEntityRepository
{

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuranceCase::class);
    }

    /**
     * @param InsuranceCase $insuranceCase
     * @return InsuranceCase
     */
    public function persist(InsuranceCase $insuranceCase): InsuranceCase
    {
        $this->getEntityManager()->persist($insuranceCase);

        return $insuranceCase;
    }

    /**
     * @param InsuranceCase $insuranceCase
     * @param bool $isPersist
     * @return InsuranceCase
     */
    public function save(InsuranceCase $insuranceCase, bool $isPersist = true): InsuranceCase
    {
        if ($isPersist) {
            $this->persist($insuranceCase);
        }

        $this->getEntityManager()->flush();

        return $insuranceCase;
    }

    /**
     * @param InsuranceCase $insuranceCase
     * @return void
     */
    public function delete(InsuranceCase $insuranceCase): void
    {
        $this->getEntityManager()->remove($insuranceCase);
        $this->getEntityManager()->flush();
    }

}
