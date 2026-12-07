<?php

namespace App\Repository\PolicyType;

use App\Entity\PolicyType\PolicyType;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<PolicyType>
 */
class PolicyTypeRepository extends BaseRepository
{

    public const FIELDS = [
        'id'          => ['id', self::TYPE_EQUAL],
        'name'        => ['name', self::TYPE_LIKE],
        'description' => ['description', self::TYPE_LIKE],
        'basePrice'   => ['basePrice', self::TYPE_BETWEEN]
    ];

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
