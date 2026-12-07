<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

abstract class Controller
{

    public const TYPE_EQUAL = 'EQUAL';
    public const TYPE_LIKE = 'LIKE';
    public const TYPE_BETWEEN = 'BETWEEN';

    public const DEFAULT_PAGE = 1;
    public const DEFAULT_ITEMS_PER_PAGE = 10;
    public const MAX_ITEMS_PER_PAGE = 100;

    private const BETWEEN_OPERATORS = [
        'gte' => '>=',
        'lte' => '<='
    ];

    /**
     * @param Builder $query
     * @param array $criteria
     * @param array $fields
     * @return array
     */
    protected function getItems(Builder $query, array $criteria, array $fields): array
    {
        $query = $this->filterData($query, $criteria, $fields);

        $page = $this->getPositiveInt($criteria, 'page', self::DEFAULT_PAGE);
        $itemsPerPage = min(
            $this->getPositiveInt($criteria, 'itemsPerPage', self::DEFAULT_ITEMS_PER_PAGE),
            self::MAX_ITEMS_PER_PAGE
        );

        $totalItems = (clone $query)->count();

        $items = $query
            ->orderBy($query->getModel()->getTable() . '.id')
            ->offset(($page - 1) * $itemsPerPage)
            ->limit($itemsPerPage)
            ->get();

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
     * @param Builder $query
     * @param array $criteria
     * @param array $fields
     * @return Builder
     */
    protected function filterData(Builder $query, array $criteria, array $fields): Builder
    {
        foreach ($fields as $field => $type) {
            if (!isset($criteria[$field]) || $criteria[$field] === '') {
                continue;
            }

            $value = $criteria[$field];

            if (is_array($value) && $type !== self::TYPE_BETWEEN) {
                abort(Response::HTTP_BAD_REQUEST, 'Invalid value for filter ' . $field);
            }

            switch ($type) {
                case self::TYPE_LIKE:
                    $query->where($field, 'LIKE', '%' . addcslashes($value, '%_') . '%');
                    break;

                case self::TYPE_BETWEEN:
                    if (!is_array($value)) {
                        $query->where($field, '=', $value);
                        break;
                    }

                    foreach (self::BETWEEN_OPERATORS as $key => $operator) {
                        if (!isset($value[$key]) || $value[$key] === '') {
                            continue;
                        }

                        if (is_array($value[$key])) {
                            abort(Response::HTTP_BAD_REQUEST, 'Invalid value for filter ' . $field . '[' . $key . ']');
                        }

                        $query->where($field, $operator, $value[$key]);
                    }
                    break;

                default:
                    $query->where($field, '=', $value);
            }
        }

        return $query;
    }

    /**
     * @param array $data
     * @param array $fields
     * @return void
     */
    protected function checkRequiredFields(array $data, array $fields): void
    {
        $missingFields = [];

        foreach ($fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                $missingFields[] = $field;
            }
        }

        if (!empty($missingFields)) {
            abort(Response::HTTP_BAD_REQUEST, 'Missing required fields: ' . implode(', ', $missingFields));
        }
    }

    /**
     * @param string $modelClass
     * @param mixed $id
     * @param string $message
     * @return Model
     */
    protected function checkIfObjectExist(string $modelClass, mixed $id, string $message): Model
    {
        $object = $modelClass::find($id);

        if (empty($object)) {
            abort(Response::HTTP_NOT_FOUND, $message);
        }

        return $object;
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
            abort(Response::HTTP_BAD_REQUEST, $key . ' must be a positive integer');
        }

        return $value;
    }

}
