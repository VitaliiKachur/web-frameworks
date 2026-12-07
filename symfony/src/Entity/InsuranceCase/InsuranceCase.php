<?php

namespace App\Entity\InsuranceCase;

use App\Entity\CaseDocument\CaseDocument;
use App\Entity\Policy\Policy;
use App\Repository\InsuranceCase\InsuranceCaseRepository;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: InsuranceCaseRepository::class)]
class InsuranceCase implements JsonSerializable
{

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_PAID = 'paid';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Policy::class, inversedBy: 'insuranceCases')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Policy $policy = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $caseDate = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $claimAmount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2, nullable: true)]
    private ?string $payoutAmount = null;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_PENDING;

    #[ORM\OneToMany(targetEntity: CaseDocument::class, mappedBy: 'insuranceCase')]
    private Collection $documents;

    /**
     * InsuranceCase constructor.
     */
    public function __construct()
    {
        $this->documents = new ArrayCollection();
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection
     */
    public function getDocuments(): Collection
    {
        return $this->documents;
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
     * @return DateTimeInterface|null
     */
    public function getCaseDate(): ?DateTimeInterface
    {
        return $this->caseDate;
    }

    /**
     * @param DateTimeInterface $caseDate
     * @return $this
     */
    public function setCaseDate(DateTimeInterface $caseDate): static
    {
        $this->caseDate = $caseDate;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string $description
     * @return $this
     */
    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getClaimAmount(): ?string
    {
        return $this->claimAmount;
    }

    /**
     * @param string $claimAmount
     * @return $this
     */
    public function setClaimAmount(string $claimAmount): static
    {
        $this->claimAmount = $claimAmount;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPayoutAmount(): ?string
    {
        return $this->payoutAmount;
    }

    /**
     * @param string|null $payoutAmount
     * @return $this
     */
    public function setPayoutAmount(?string $payoutAmount): static
    {
        $this->payoutAmount = $payoutAmount;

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
            'id'           => $this->id,
            'policy'       => $this->policy,
            'caseDate'     => $this->caseDate?->format('Y-m-d'),
            'description'  => $this->description,
            'claimAmount'  => $this->claimAmount,
            'payoutAmount' => $this->payoutAmount,
            'status'       => $this->status
        ];
    }

}
