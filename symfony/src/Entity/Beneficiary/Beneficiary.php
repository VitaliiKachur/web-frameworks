<?php

namespace App\Entity\Beneficiary;

use App\Entity\Policy\Policy;
use App\Repository\Beneficiary\BeneficiaryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: BeneficiaryRepository::class)]
class Beneficiary implements JsonSerializable
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Policy::class, inversedBy: 'beneficiaries')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Policy $policy = null;

    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    /**
     * Relationship to the policy holder: spouse, child, parent, ...
     */
    #[ORM\Column(length: 50)]
    private ?string $relationship = null;

    /**
     * Share of the payout in percent (0.01 - 100)
     */
    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $sharePercent = null;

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
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    /**
     * @param string $firstName
     * @return $this
     */
    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * @param string $lastName
     * @return $this
     */
    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRelationship(): ?string
    {
        return $this->relationship;
    }

    /**
     * @param string $relationship
     * @return $this
     */
    public function setRelationship(string $relationship): static
    {
        $this->relationship = $relationship;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getSharePercent(): ?string
    {
        return $this->sharePercent;
    }

    /**
     * @param string $sharePercent
     * @return $this
     */
    public function setSharePercent(string $sharePercent): static
    {
        $this->sharePercent = $sharePercent;

        return $this;
    }

    /**
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id'           => $this->id,
            'policyId'     => $this->policy?->getId(),
            'firstName'    => $this->firstName,
            'lastName'     => $this->lastName,
            'relationship' => $this->relationship,
            'sharePercent' => $this->sharePercent
        ];
    }

}
