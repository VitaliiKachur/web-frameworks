<?php

namespace App\Entity\Payment;

use App\Entity\Policy\Policy;
use App\Repository\Payment\PaymentRepository;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
class Payment implements JsonSerializable
{

    public const METHOD_CARD = 'card';
    public const METHOD_CASH = 'cash';
    public const METHOD_TRANSFER = 'transfer';

    public const METHODS = [
        self::METHOD_CARD,
        self::METHOD_CASH,
        self::METHOD_TRANSFER
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PAID,
        self::STATUS_FAILED
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Policy::class, inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Policy $policy = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $amount = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $paymentDate = null;

    #[ORM\Column(length: 20)]
    private ?string $method = null;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_PENDING;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Policy|null
     */
    public function getPolicy(): ?Policy
    {
        return $this->policy;
    }

    /**
     * @param Policy $policy
     * @return $this
     */
    public function setPolicy(Policy $policy): static
    {
        $this->policy = $policy;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getAmount(): ?string
    {
        return $this->amount;
    }

    /**
     * @param string $amount
     * @return $this
     */
    public function setAmount(string $amount): static
    {
        $this->amount = $amount;

        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getPaymentDate(): ?DateTimeInterface
    {
        return $this->paymentDate;
    }

    /**
     * @param DateTimeInterface $paymentDate
     * @return $this
     */
    public function setPaymentDate(DateTimeInterface $paymentDate): static
    {
        $this->paymentDate = $paymentDate;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getMethod(): ?string
    {
        return $this->method;
    }

    /**
     * @param string $method
     * @return $this
     */
    public function setMethod(string $method): static
    {
        $this->method = $method;

        return $this;
    }

    /**
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id'          => $this->id,
            'policyId'    => $this->policy?->getId(),
            'amount'      => $this->amount,
            'paymentDate' => $this->paymentDate?->format('Y-m-d'),
            'method'      => $this->method,
            'status'      => $this->status
        ];
    }

}
