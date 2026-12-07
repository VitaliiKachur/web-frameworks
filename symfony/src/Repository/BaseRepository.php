<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

abstract class BaseRepository extends ServiceEntityRepository
{

    public const TYPE_EQUAL = 'EQUAL';
    public const TYPE_LIKE = 'LIKE';
    public const TYPE_BETWEEN = 'BETWEEN';

    public const DEFAULT_PAGE = 1;
    public const DEFAULT_ITEMS_PER_PAGE = 10;
    public const MAX_ITEMS_PER_PAGE = 100;

    private const ALIAS = 'entity';

    private const BETWEEN_OPERATORS = [
        'gte' => '>=',
        'lte' => '<='
    ];

    /**
     * Query parameter => [entity field, filter type]
     */
    public const FIELDS = [];

    /**
     * @param array $criteria
     * @return array
     */
    public function getItems(array $criteria = []): array
    {
        $queryBuilder = $this->createQueryBuilder(self::ALIAS);

        $queryBuilder = $this->filterData($queryBuilder, $criteria);

        $page = $this->getPositiveInt($criteria, 'page', self::DEFAULT_PAGE);
        $itemsPerPage = min(
            $this->getPositiveInt($criteria, 'itemsPerPage', self::DEFAULT_ITEMS_PER_PAGE),
            self::MAX_ITEMS_PER_PAGE
        );

        $totalItems = (int) (clone $queryBuilder)
            ->select('COUNT(' . self::ALIAS . '.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $items = $queryBuilder
            ->orderBy(self::ALIAS . '.id', 'ASC')
            ->setFirstResult(($page - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage)
            ->getQuery()
            ->getResult();

        return [
            'data'       => $items,
            'pagination' => [
                'page'         => $page,
                'itemsPerPage' => $itemsPerPage,
                'totalItems'   => $totalItems,
                'totalPages'   => (int) ceil($totalItems / $itemsPerPage)
            ]
        ];
    }

    /**
     * @param QueryBuilder $queryBuilder
     * @param array $criteria
     * @return QueryBuilder
     */
    public function filterData(QueryBuilder $queryBuilder, array $criteria = []): QueryBuilder
    {
        foreach (static::FIELDS as $param => [$field, $type]) {
            if (!isset($criteria[$param]) || $criteria[$param] === '') {
                continue;
            }

            $value = $criteria[$param];
            $column = self::ALIAS . '.' . $field;

            if (is_array($value) && $type !== self::TYPE_BETWEEN) {
                throw new BadRequestHttpException('Invalid value for filter ' . $param);
            }

            switch ($type) {
                case self::TYPE_LIKE:
                    $queryBuilder
                        ->andWhere($queryBuilder->expr()->like($column, ':' . $param))
                        ->setParameter($param, '%' . addcslashes($value, '%_') . '%');
                    break;

                case self::TYPE_BETWEEN:
                    if (!is_array($value)) {
                        $queryBuilder
                            ->andWhere($column . ' = :' . $param)
                            ->setParameter($param, $value);
                        break;
                    }

                    foreach (self::BETWEEN_OPERATORS as $key => $operator) {
                        if (!isset($value[$key]) || $value[$key] === '') {
                            continue;
                        }

                        if (is_array($value[$key])) {
                            throw new BadRequestHttpException('Invalid value for filter ' . $param . '[' . $key . ']');
                        }

                        $queryBuilder
                            ->andWhere($column . ' ' . $operator . ' :' . $param . ucfirst($key))
                            ->setParameter($param . ucfirst($key), $value[$key]);
                    }
                    break;

                default:
                    $queryBuilder
                        ->andWhere($column . ' = :' . $param)
                        ->setParameter($param, $value);
            }
        }

        return $queryBuilder;
    }

    /**
     * @param array $criteria
     * @param string $key
     * @param int $default
     * @return int
     */
    private function getPositiveInt(array $criteria, string $key, int $default): int
    {
        if (!isset($criteria[$key]) || $criteria[$key] === '') {
            return $default;
        }

        $value = filter_var($criteria[$key], FILTER_VALIDATE_INT);

        if ($value === false || $value < 1) {
            throw new BadRequestHttpException($key . ' must be a positive integer');
        }

        return $value;
    }

}
