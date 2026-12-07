<?php

namespace App\Entity\Policy;

use App\Entity\Agent\Agent;
use App\Entity\Beneficiary\Beneficiary;
use App\Entity\Client\Client;
use App\Entity\InsuranceCase\InsuranceCase;
use App\Entity\InsuredObject\InsuredObject;
use App\Entity\Payment\Payment;
use App\Entity\PolicyType\PolicyType;
use App\Repository\Policy\PolicyRepository;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: PolicyRepository::class)]
class Policy implements JsonSerializable
{

    public const STATUS_ACTIVE = 'active';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_CANCELLED = 'cancelled';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $policyNumber = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'policies')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\ManyToOne(targetEntity: Agent::class, inversedBy: 'policies')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Agent $agent = null;

    #[ORM\ManyToOne(targetEntity: PolicyType::class, inversedBy: 'policies')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PolicyType $policyType = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $endDate = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $premium = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $coverageAmount = null;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_ACTIVE;

    #[ORM\OneToMany(targetEntity: InsuranceCase::class, mappedBy: 'policy')]
    private Collection $insuranceCases;

    #[ORM\OneToMany(targetEntity: InsuredObject::class, mappedBy: 'policy')]
    private Collection $insuredObjects;

    #[ORM\OneToMany(targetEntity: Beneficiary::class, mappedBy: 'policy')]
    private Collection $beneficiaries;

    #[ORM\OneToMany(targetEntity: Payment::class, mappedBy: 'policy')]
    private Collection $payments;

    /**
     * Policy constructor.
     */
    public function __construct()
    {
        $this->insuranceCases = new ArrayCollection();
        $this->insuredObjects = new ArrayCollection();
        $this->beneficiaries = new ArrayCollection();
        $this->payments = new ArrayCollection();
    }

    /**
     * @return Collection
     */
    public function getInsuredObjects(): Collection
    {
        return $this->insuredObjects;
    }

    /**
     * @return Collection
     */
    public function getBeneficiaries(): Collection
    {
        return $this->beneficiaries;
    }

    /**
     * @return Collection
     */
    public function getPayments(): Collection
    {
        return $this->payments;
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string|null
     */
    public function getPolicyNumber(): ?string
    {
        return $this->policyNumber;
    }

    /**
     * @param string $policyNumber
     * @return $this
     */
    public function setPolicyNumber(string $policyNumber): static
    {
        $this->policyNumber = $policyNumber;

        return $this;
    }

    /**
     * @return Client|null
     */
    public function getClient(): ?Client
    {
        return $this->client;
    }

    /**
     * @param Client $client
     * @return $this
     */
    public function setClient(Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    /**
     * @return Agent|null
     */
    public function getAgent(): ?Agent
    {
        return $this->agent;
    }

    /**
     * @param Agent|null $agent
     * @return $this
     */
    public function setAgent(?Agent $agent): static
    {
        $this->agent = $agent;

        return $this;
    }

    /**
     * @return PolicyType|null
     */
    public function getPolicyType(): ?PolicyType
    {
        return $this->policyType;
    }

    /**
     * @param PolicyType $policyType
     * @return $this
     */
    public function setPolicyType(PolicyType $policyType): static
    {
        $this->policyType = $policyType;

        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getStartDate(): ?DateTimeInterface
    {
        return $this->startDate;
    }

    /**
     * @param DateTimeInterface $startDate
     * @return $this
     */
    public function setStartDate(DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getEndDate(): ?DateTimeInterface
    {
        return $this->endDate;
    }

    /**
     * @param DateTimeInterface $endDate
     * @return $this
     */
    public function setEndDate(DateTimeInterface $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPremium(): ?string
    {
        return $this->premium;
    }

    /**
     * @param string $premium
     * @return $this
     */
    public function setPremium(string $premium): static
    {
        $this->premium = $premium;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCoverageAmount(): ?string
    {
        return $this->coverageAmount;
    }

    /**
     * @param string $coverageAmount
     * @return $this
     */
    public function setCoverageAmount(string $coverageAmount): static
    {
        $this->coverageAmount = $coverageAmount;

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
     * @return Collection
     */
    public function getInsuranceCases(): Collection
    {
        return $this->insuranceCases;
    }

    /**
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id'             => $this->id,
            'policyNumber'   => $this->policyNumber,
            'client'         => $this->client,
            'agent'          => $this->agent,
            'policyType'     => $this->policyType,
            'startDate'      => $this->startDate?->format('Y-m-d'),
            'endDate'        => $this->endDate?->format('Y-m-d'),
            'premium'        => $this->premium,
            'coverageAmount' => $this->coverageAmount,
            'status'         => $this->status
        ];
    }

}
