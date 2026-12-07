<?php

namespace App\Service;

use DateTime;
use Exception;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

abstract class BaseService
{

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
            throw new BadRequestHttpException('Missing required fields: ' . implode(', ', $missingFields));
        }
    }

    /**
     * @param string $value
     * @param string $field
     * @return DateTime
     */
    protected function parseDate(string $value, string $field): DateTime
    {
        try {
            return new DateTime($value);
        } catch (Exception) {
            throw new BadRequestHttpException('Invalid date in field ' . $field);
        }
    }

}
