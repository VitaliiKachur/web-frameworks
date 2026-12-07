<?php

namespace App\Http\Controllers;

use App\Models\PolicyType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PolicyTypeController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getPolicyTypes(Request $request): JsonResponse
    {
        $queryParams = $request->query();

        $policyTypes = $this->getItems(PolicyType::query(), $queryParams, PolicyType::FIELDS);

        return response()->json($policyTypes, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getPolicyTypeById(string $id): JsonResponse
    {
        $policyType = $this->checkIfObjectExist(PolicyType::class, $id, 'Policy type not found');

        return response()->json($policyType, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createPolicyType(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRequiredFields($data, ['name', 'base_price']);

        $policyType = DB::transaction(function () use ($data) {
            $policyType = new PolicyType();

            $policyType->fill($data);

            $policyType->save();

            return $policyType->refresh();
        });

        return response()->json($policyType, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updatePolicyTypeById(string $id, Request $request): JsonResponse
    {
        $policyType = $this->checkIfObjectExist(PolicyType::class, $id, 'Policy type not found');

        $data = json_decode($request->getContent(), true) ?? [];

        $policyType->fill($data);

        $policyType->save();

        return response()->json($policyType, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deletePolicyTypeById(string $id): JsonResponse
    {
        $policyType = $this->checkIfObjectExist(PolicyType::class, $id, 'Policy type not found');

        $policyType->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

}
