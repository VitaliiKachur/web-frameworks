<?php

namespace App\Repository\Payment;

use App\Entity\Payment\Payment;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<Payment>
 */
class PaymentRepository extends BaseRepository
{

    public const FIELDS = [
        'id'          => ['id', self::TYPE_EQUAL],
        'policyId'    => ['policy', self::TYPE_EQUAL],
        'amount'      => ['amount', self::TYPE_BETWEEN],
        'paymentDate' => ['paymentDate', self::TYPE_BETWEEN],
        'method'      => ['method', self::TYPE_EQUAL],
        'status'      => ['status', self::TYPE_EQUAL]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Payment::class);
    }

    /**
     * @param Payment $payment
     * @return Payment
     */
    public function persist(Payment $payment): Payment
    {
        $this->getEntityManager()->persist($payment);

        return $payment;
    }

    /**
     * @param Payment $payment
     * @param bool $isPersist
     * @return Payment
     */
    public function save(Payment $payment, bool $isPersist = true): Payment
    {
        if ($isPersist) {
            $this->persist($payment);
        }

        $this->getEntityManager()->flush();

        return $payment;
    }

    /**
     * @param Payment $payment
     * @return void
     */
    public function delete(Payment $payment): void
    {
        $this->getEntityManager()->remove($payment);
        $this->getEntityManager()->flush();
    }

}
