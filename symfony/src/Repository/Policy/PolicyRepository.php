<?php

namespace App\Repository\Policy;

use App\Entity\Policy\Policy;
use App\Repository\BaseRepository;
use DateTimeInterface;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<Policy>
 */
class PolicyRepository extends BaseRepository
{

    public const FIELDS = [
        'id'             => ['id', self::TYPE_EQUAL],
        'policyNumber'   => ['policyNumber', self::TYPE_LIKE],
        'clientId'       => ['client', self::TYPE_EQUAL],
        'agentId'        => ['agent', self::TYPE_EQUAL],
        'policyTypeId'   => ['policyType', self::TYPE_EQUAL],
        'startDate'      => ['startDate', self::TYPE_BETWEEN],
        'endDate'        => ['endDate', self::TYPE_BETWEEN],
        'premium'        => ['premium', self::TYPE_BETWEEN],
        'coverageAmount' => ['coverageAmount', self::TYPE_BETWEEN],
        'status'         => ['status', self::TYPE_EQUAL]
    ];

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

    /**
     * Active policies whose end date is before the given date.
     *
     * @param DateTimeInterface $date
     * @return Policy[]
     */
    public function findActiveEndedBefore(DateTimeInterface $date): array
    {
        return $this->createQueryBuilder('policy')
            ->andWhere('policy.status = :status')
            ->andWhere('policy.endDate < :date')
            ->setParameter('status', Policy::STATUS_ACTIVE)
            ->setParameter('date', $date->format('Y-m-d'))
            ->orderBy('policy.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Marks all active policies whose end date is before the given date as expired.
     *
     * @param DateTimeInterface $date
     * @return int number of updated policies
     */
    public function expireActiveEndedBefore(DateTimeInterface $date): int
    {
        return $this->createQueryBuilder('policy')
            ->update()
            ->set('policy.status', ':expired')
            ->andWhere('policy.status = :status')
            ->andWhere('policy.endDate < :date')
            ->setParameter('expired', Policy::STATUS_EXPIRED)
            ->setParameter('status', Policy::STATUS_ACTIVE)
            ->setParameter('date', $date->format('Y-m-d'))
            ->getQuery()
            ->execute();
    }

}
