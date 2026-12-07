<?php

namespace App\Controller\Client;

use App\Entity\Client\Client;
use App\Entity\User\User;
use App\Service\Client\ClientService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/clients')]
final class ClientController extends AbstractController
{

    /**
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $entityManager;

    /**
     * @var ClientService
     */
    private ClientService $clientService;

    /**
     * @param EntityManagerInterface $entityManager
     * @param ClientService $clientService
     */
    public function __construct(EntityManagerInterface $entityManager, ClientService $clientService)
    {
        $this->entityManager = $entityManager;
        $this->clientService = $clientService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_get_clients', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getClients(Request $request): JsonResponse
    {
        $queryParams = $request->query->all();

        $clients = $this->entityManager->getRepository(Client::class)->getItems($queryParams);

        return $this->json($clients, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_get_client_by_id', methods: [Request::METHOD_GET])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function getClientById(string $id): JsonResponse
    {
        $client = $this->clientService->checkIfObjectExist($id);

        return $this->json($client, Response::HTTP_OK);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('', name: 'app_create_client', methods: [Request::METHOD_POST])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function createClient(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $client = $this->clientService->createClient($requestData);

        return $this->json($client, Response::HTTP_CREATED);
    }

    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_update_client_by_id', methods: [Request::METHOD_PATCH])]
    #[IsGranted(User::ROLE_MANAGER)]
    public function updateClientById(string $id, Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        $client = $this->clientService->updateClient($id, $requestData);

        return $this->json($client, Response::HTTP_OK);
    }

    /**
     * @param string $id
     * @return JsonResponse
     */
    #[Route('/{id}', name: 'app_delete_client_by_id', methods: [Request::METHOD_DELETE])]
    #[IsGranted(User::ROLE_ADMIN)]
    public function deleteClientById(string $id): JsonResponse
    {
        $client = $this->clientService->checkIfObjectExist($id);

        $this->clientService->deleteClient($client);

        return $this->json([], Response::HTTP_NO_CONTENT);
    }

}
