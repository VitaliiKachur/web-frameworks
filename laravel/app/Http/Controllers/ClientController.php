<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ClientController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getClients(Request $request): JsonResponse
    {
        $queryParams = $request->query();

        $clients = $this->getItems(Client::query(), $queryParams, Client::FIELDS);

        return response()->json($clients, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function getClientById(string $id): JsonResponse
    {
        $client = $this->checkIfObjectExist(Client::class, $id, 'Client not found');

        return response()->json($client, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function createClient(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $this->checkRequiredFields($data, ['first_name', 'last_name', 'email']);

        $client = DB::transaction(function () use ($data) {
            $client = new Client();

            $client->fill($data);

            $client->save();

            return $client->refresh();
        });

        return response()->json($client, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    public function updateClientById(string $id, Request $request): JsonResponse
    {
        $client = $this->checkIfObjectExist(Client::class, $id, 'Client not found');

        $data = json_decode($request->getContent(), true) ?? [];

        $client->fill($data);

        $client->save();

        return response()->json($client, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    public function deleteClientById(string $id): JsonResponse
    {
        $client = $this->checkIfObjectExist(Client::class, $id, 'Client not found');

        $client->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }

}
