<?php

namespace App\Repository\Beneficiary;

use App\Entity\Beneficiary\Beneficiary;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<Beneficiary>
 */
class BeneficiaryRepository extends BaseRepository
{

    public const FIELDS = [
        'id'           => ['id', self::TYPE_EQUAL],
        'policyId'     => ['policy', self::TYPE_EQUAL],
        'firstName'    => ['firstName', self::TYPE_LIKE],
        'lastName'     => ['lastName', self::TYPE_LIKE],
        'relationship' => ['relationship', self::TYPE_LIKE],
        'sharePercent' => ['sharePercent', self::TYPE_BETWEEN]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Beneficiary::class);
    }

    /**
     * @param Beneficiary $beneficiary
     * @return Beneficiary
     */
    public function persist(Beneficiary $beneficiary): Beneficiary
    {
        $this->getEntityManager()->persist($beneficiary);

        return $beneficiary;
    }

    /**
     * @param Beneficiary $beneficiary
     * @param bool $isPersist
     * @return Beneficiary
     */
    public function save(Beneficiary $beneficiary, bool $isPersist = true): Beneficiary
    {
        if ($isPersist) {
            $this->persist($beneficiary);
        }

        $this->getEntityManager()->flush();

        return $beneficiary;
    }

    /**
     * @param Beneficiary $beneficiary
     * @return void
     */
    public function delete(Beneficiary $beneficiary): void
    {
        $this->getEntityManager()->remove($beneficiary);
        $this->getEntityManager()->flush();
    }

}
