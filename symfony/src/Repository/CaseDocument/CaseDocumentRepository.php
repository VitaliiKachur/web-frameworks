<?php

namespace App\Repository\CaseDocument;

use App\Entity\CaseDocument\CaseDocument;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<CaseDocument>
 */
class CaseDocumentRepository extends BaseRepository
{

    public const FIELDS = [
        'id'              => ['id', self::TYPE_EQUAL],
        'insuranceCaseId' => ['insuranceCase', self::TYPE_EQUAL],
        'title'           => ['title', self::TYPE_LIKE],
        'documentType'    => ['documentType', self::TYPE_EQUAL],
        'fileUrl'         => ['fileUrl', self::TYPE_LIKE],
        'uploadedAt'      => ['uploadedAt', self::TYPE_BETWEEN]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CaseDocument::class);
    }

    /**
     * @param CaseDocument $caseDocument
     * @return CaseDocument
     */
    public function persist(CaseDocument $caseDocument): CaseDocument
    {
        $this->getEntityManager()->persist($caseDocument);

        return $caseDocument;
    }

    /**
     * @param CaseDocument $caseDocument
     * @param bool $isPersist
     * @return CaseDocument
     */
    public function save(CaseDocument $caseDocument, bool $isPersist = true): CaseDocument
    {
        if ($isPersist) {
            $this->persist($caseDocument);
        }

        $this->getEntityManager()->flush();

        return $caseDocument;
    }

    /**
     * @param CaseDocument $caseDocument
     * @return void
     */
    public function delete(CaseDocument $caseDocument): void
    {
        $this->getEntityManager()->remove($caseDocument);
        $this->getEntityManager()->flush();
    }

}
