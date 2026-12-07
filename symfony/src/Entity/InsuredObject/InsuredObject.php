<?php

namespace App\Entity\InsuredObject;

use App\Entity\Policy\Policy;
use App\Repository\InsuredObject\InsuredObjectRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: InsuredObjectRepository::class)]
class InsuredObject implements JsonSerializable
{

    public const TYPE_VEHICLE = 'vehicle';
    public const TYPE_PROPERTY = 'property';
    public const TYPE_PERSON = 'person';
    public const TYPE_OTHER = 'other';

    public const TYPES = [
        self::TYPE_VEHICLE,
        self::TYPE_PROPERTY,
        self::TYPE_PERSON,
        self::TYPE_OTHER
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Policy::class, inversedBy: 'insuredObjects')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Policy $policy = null;

    #[ORM\Column(length: 20)]
    private ?string $type = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    /**
     * VIN, registration number, cadastral number, etc.
     */
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $identifier = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $estimatedValue = null;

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
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string $type
     * @return $this
     */
    public function setType(string $type): static
    {
        $this->type = $type;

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
    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }

    /**
     * @param string|null $identifier
     * @return $this
     */
    public function setIdentifier(?string $identifier): static
    {
        $this->identifier = $identifier;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getEstimatedValue(): ?string
    {
        return $this->estimatedValue;
    }

    /**
     * @param string $estimatedValue
     * @return $this
     */
    public function setEstimatedValue(string $estimatedValue): static
    {
        $this->estimatedValue = $estimatedValue;

        return $this;
    }

    /**
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id'             => $this->id,
            'policyId'       => $this->policy?->getId(),
            'type'           => $this->type,
            'description'    => $this->description,
            'identifier'     => $this->identifier,
            'estimatedValue' => $this->estimatedValue
        ];
    }

}
