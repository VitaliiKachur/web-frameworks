<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCase;
use App\Models\Policy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class InsuranceCaseController extends Controller
{

    /**
     * @var string[]
     */
    private const RELATIONS = [
        'policy.client'
    ];

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getInsuranceCases(Request $request): JsonResponse
    {
        $queryParams = $request->query();

        $insuranceCases = $this->getItems(InsuranceCase::with(self::RELATIONS), $queryParams, InsuranceCase::FIELDS);

        return response()->json($insuranceCases, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getInsuranceCaseById(string $id): JsonResponse
    {
        $insuranceCase = $this->checkIfObjectExist(InsuranceCase::class, $id, 'Insurance case not found');

        return response()->json($insuranceCase->load(self::RELATIONS), Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createInsuranceCase(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRequiredFields($data, ['policy_id', 'case_date', 'description', 'claim_amount']);

        $this->checkIfObjectExist(Policy::class, $data['policy_id'], 'Policy not found');

        $insuranceCase = DB::transaction(function () use ($data) {
            $insuranceCase = new InsuranceCase();

            $insuranceCase->fill($data);

            $insuranceCase->save();

            return $insuranceCase->refresh();
        });

        return response()->json($insuranceCase->load(self::RELATIONS), Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updateInsuranceCaseById(string $id, Request $request): JsonResponse
    {
        $insuranceCase = $this->checkIfObjectExist(InsuranceCase::class, $id, 'Insurance case not found');

        $data = json_decode($request->getContent(), true) ?? [];

        if (isset($data['policy_id'])) {
            $this->checkIfObjectExist(Policy::class, $data['policy_id'], 'Policy not found');
        }

        $insuranceCase->fill($data);

        $insuranceCase->save();

        return response()->json($insuranceCase->load(self::RELATIONS), Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deleteInsuranceCaseById(string $id): JsonResponse
    {
        $insuranceCase = $this->checkIfObjectExist(InsuranceCase::class, $id, 'Insurance case not found');

        $insuranceCase->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

}
