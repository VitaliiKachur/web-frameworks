<?php

namespace App\Entity\CaseDocument;

use App\Entity\InsuranceCase\InsuranceCase;
use App\Repository\CaseDocument\CaseDocumentRepository;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

#[ORM\Entity(repositoryClass: CaseDocumentRepository::class)]
class CaseDocument implements JsonSerializable
{

    public const TYPE_PHOTO = 'photo';
    public const TYPE_POLICE_REPORT = 'police_report';
    public const TYPE_MEDICAL_REPORT = 'medical_report';
    public const TYPE_INVOICE = 'invoice';
    public const TYPE_OTHER = 'other';

    public const TYPES = [
        self::TYPE_PHOTO,
        self::TYPE_POLICE_REPORT,
        self::TYPE_MEDICAL_REPORT,
        self::TYPE_INVOICE,
        self::TYPE_OTHER
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: InsuranceCase::class, inversedBy: 'documents')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?InsuranceCase $insuranceCase = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 30)]
    private ?string $documentType = null;

    /**
     * Link to the file in a storage
     */
    #[ORM\Column(length: 500)]
    private ?string $fileUrl = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?DateTimeInterface $uploadedAt = null;

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return InsuranceCase|null
     */
    public function getInsuranceCase(): ?InsuranceCase
    {
        return $this->insuranceCase;
    }

    /**
     * @param InsuranceCase $insuranceCase
     * @return $this
     */
    public function setInsuranceCase(InsuranceCase $insuranceCase): static
    {
        $this->insuranceCase = $insuranceCase;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     * @return $this
     */
    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDocumentType(): ?string
    {
        return $this->documentType;
    }

    /**
     * @param string $documentType
     * @return $this
     */
    public function setDocumentType(string $documentType): static
    {
        $this->documentType = $documentType;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFileUrl(): ?string
    {
        return $this->fileUrl;
    }

    /**
     * @param string $fileUrl
     * @return $this
     */
    public function setFileUrl(string $fileUrl): static
    {
        $this->fileUrl = $fileUrl;

        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getUploadedAt(): ?DateTimeInterface
    {
        return $this->uploadedAt;
    }

    /**
     * @param DateTimeInterface $uploadedAt
     * @return $this
     */
    public function setUploadedAt(DateTimeInterface $uploadedAt): static
    {
        $this->uploadedAt = $uploadedAt;

        return $this;
    }

    /**
     * @return mixed
     */
    public function jsonSerialize(): mixed
    {
        return [
            'id'              => $this->id,
            'insuranceCaseId' => $this->insuranceCase?->getId(),
            'title'           => $this->title,
            'documentType'    => $this->documentType,
            'fileUrl'         => $this->fileUrl,
            'uploadedAt'      => $this->uploadedAt?->format('Y-m-d')
        ];
    }

}
