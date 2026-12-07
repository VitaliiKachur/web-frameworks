<?php

namespace App\Repository\InsuranceCase;

use App\Entity\InsuranceCase\InsuranceCase;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<InsuranceCase>
 */
class InsuranceCaseRepository extends BaseRepository
{

    public const FIELDS = [
        'id'           => ['id', self::TYPE_EQUAL],
        'policyId'     => ['policy', self::TYPE_EQUAL],
        'caseDate'     => ['caseDate', self::TYPE_BETWEEN],
        'description'  => ['description', self::TYPE_LIKE],
        'claimAmount'  => ['claimAmount', self::TYPE_BETWEEN],
        'payoutAmount' => ['payoutAmount', self::TYPE_BETWEEN],
        'status'       => ['status', self::TYPE_EQUAL]
    ];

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
