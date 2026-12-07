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

    /**
     * @param mixed $value
     * @param array $allowedValues
     * @param string $field
     * @return string
     */
    protected function checkAllowedValue(mixed $value, array $allowedValues, string $field): string
    {
        if (!in_array($value, $allowedValues, true)) {
            throw new BadRequestHttpException(
                'Field ' . $field . ' must be one of: ' . implode(', ', $allowedValues)
            );
        }

        return $value;
    }

    /**
     * @param mixed $value
     * @param string $field
     * @param float $min
     * @param float|null $max
     * @return string
     */
    protected function checkNumber(mixed $value, string $field, float $min = 0, ?float $max = null): string
    {
        if (!is_numeric($value) || $value < $min || ($max !== null && $value > $max)) {
            $range = $max === null ? 'not less than ' . $min : 'between ' . $min . ' and ' . $max;

            throw new BadRequestHttpException('Field ' . $field . ' must be a number ' . $range);
        }

        return (string) $value;
    }

}
