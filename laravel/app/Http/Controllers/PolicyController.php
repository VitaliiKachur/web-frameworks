<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Client;
use App\Models\Policy;
use App\Models\PolicyType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class PolicyController extends Controller
{

    /**
     * @var string[]
     */
    private const RELATIONS = [
        'client',
        'agent',
        'policyType'
    ];

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getPolicies(Request $request): JsonResponse
    {
        $queryParams = $request->query();

        $policies = $this->getItems(Policy::with(self::RELATIONS), $queryParams, Policy::FIELDS);

        return response()->json($policies, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getPolicyById(string $id): JsonResponse
    {
        $policy = $this->checkIfObjectExist(Policy::class, $id, 'Policy not found');

        return response()->json($policy->load(self::RELATIONS), Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createPolicy(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRequiredFields($data, [
            'policy_number',
            'client_id',
            'policy_type_id',
            'start_date',
            'end_date',
            'premium',
            'coverage_amount'
        ]);

        $this->checkRelations($data);

        $policy = DB::transaction(function () use ($data) {
            $policy = new Policy();

            $policy->fill($data);

            $policy->save();

            return $policy->refresh();
        });

        return response()->json($policy->load(self::RELATIONS), Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updatePolicyById(string $id, Request $request): JsonResponse
    {
        $policy = $this->checkIfObjectExist(Policy::class, $id, 'Policy not found');

        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRelations($data);

        $policy->fill($data);

        $policy->save();

        return response()->json($policy->load(self::RELATIONS), Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deletePolicyById(string $id): JsonResponse
    {
        $policy = $this->checkIfObjectExist(Policy::class, $id, 'Policy not found');

        $policy->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

    /**
     * @param array $data
     * @return void
     */
    private function checkRelations(array $data): void
    {
        if (isset($data['client_id'])) {
            $this->checkIfObjectExist(Client::class, $data['client_id'], 'Client not found');
        }

        if (isset($data['agent_id'])) {
            $this->checkIfObjectExist(Agent::class, $data['agent_id'], 'Agent not found');
        }

        if (isset($data['policy_type_id'])) {
            $this->checkIfObjectExist(PolicyType::class, $data['policy_type_id'], 'Policy type not found');
        }
    }

}
