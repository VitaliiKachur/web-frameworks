<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AgentController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getAgents(Request $request): JsonResponse
    {
        $queryParams = $request->query();

        $agents = $this->getItems(Agent::query(), $queryParams, Agent::FIELDS);

        return response()->json($agents, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getAgentById(string $id): JsonResponse
    {
        $agent = $this->checkIfObjectExist(Agent::class, $id, 'Agent not found');

        return response()->json($agent, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createAgent(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRequiredFields($data, ['first_name', 'last_name', 'email']);

        $agent = DB::transaction(function () use ($data) {
            $agent = new Agent();

            $agent->fill($data);

            $agent->save();

            return $agent->refresh();
        });

        return response()->json($agent, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updateAgentById(string $id, Request $request): JsonResponse
    {
        $agent = $this->checkIfObjectExist(Agent::class, $id, 'Agent not found');

        $data = json_decode($request->getContent(), true) ?? [];

        $agent->fill($data);

        $agent->save();

        return response()->json($agent, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deleteAgentById(string $id): JsonResponse
    {
        $agent = $this->checkIfObjectExist(Agent::class, $id, 'Agent not found');

        $agent->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

}
