<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

abstract class Controller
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

}
