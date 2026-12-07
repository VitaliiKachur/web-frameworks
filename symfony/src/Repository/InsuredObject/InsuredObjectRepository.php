<?php

namespace App\Repository\InsuredObject;

use App\Entity\InsuredObject\InsuredObject;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<InsuredObject>
 */
class InsuredObjectRepository extends BaseRepository
{

    public const FIELDS = [
        'id'             => ['id', self::TYPE_EQUAL],
        'policyId'       => ['policy', self::TYPE_EQUAL],
        'type'           => ['type', self::TYPE_EQUAL],
        'description'    => ['description', self::TYPE_LIKE],
        'identifier'     => ['identifier', self::TYPE_LIKE],
        'estimatedValue' => ['estimatedValue', self::TYPE_BETWEEN]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InsuredObject::class);
    }

    /**
     * @param InsuredObject $insuredObject
     * @return InsuredObject
     */
    public function persist(InsuredObject $insuredObject): InsuredObject
    {
        $this->getEntityManager()->persist($insuredObject);

        return $insuredObject;
    }

    /**
     * @param InsuredObject $insuredObject
     * @param bool $isPersist
     * @return InsuredObject
     */
    public function save(InsuredObject $insuredObject, bool $isPersist = true): InsuredObject
    {
        if ($isPersist) {
            $this->persist($insuredObject);
        }

        $this->getEntityManager()->flush();

        return $insuredObject;
    }

    /**
     * @param InsuredObject $insuredObject
     * @return void
     */
    public function delete(InsuredObject $insuredObject): void
    {
        $this->getEntityManager()->remove($insuredObject);
        $this->getEntityManager()->flush();
    }

}
