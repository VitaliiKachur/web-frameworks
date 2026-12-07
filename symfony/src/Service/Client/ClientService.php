<?php

namespace App\Service\Client;

use App\Entity\Client\Client;
use App\Repository\Client\ClientRepository;
use App\Service\BaseService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ClientService extends BaseService
{

    /**
     * @var ClientRepository
     */
    private ClientRepository $clientRepository;

    /**
     * @param ClientRepository $clientRepository
     */
    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    /**
     * @param array $data
     * @return Client
     */
    public function createClient(array $data): Client
    {
        $this->checkRequiredFields($data, ['firstName', 'lastName', 'email']);

        $client = new Client();

        $client
            ->setFirstName($data['firstName'])
            ->setLastName($data['lastName'])
            ->setEmail($data['email'])
            ->setPhone($data['phone'] ?? null);

        if (isset($data['birthDate'])) {
            $client->setBirthDate($this->parseDate($data['birthDate'], 'birthDate'));
        }

        $this->clientRepository->save($client);

        return $client;
    }

    /**
     * @param string $id
     * @param array $data
     * @return Client
     */
    public function updateClient(string $id, array $data): Client
    {
        $client = $this->checkIfObjectExist($id);

        if (isset($data['firstName'])) {
            $client->setFirstName($data['firstName']);
        }

        if (isset($data['lastName'])) {
            $client->setLastName($data['lastName']);
        }

        if (isset($data['email'])) {
            $client->setEmail($data['email']);
        }

        if (isset($data['phone'])) {
            $client->setPhone($data['phone']);
        }

        if (isset($data['birthDate'])) {
            $client->setBirthDate($this->parseDate($data['birthDate'], 'birthDate'));
        }

        $this->clientRepository->save($client);

        return $client;
    }

    /**
     * @param string $id
     * @return Client
     */
    public function checkIfObjectExist(string $id): Client
    {
        /** @var Client $client */
        $client = $this->clientRepository->findOneBy(['id' => $id]);

        if (empty($client)) {
            throw new NotFoundHttpException('Client not found');
        }

        return $client;
    }

    /**
     * @param Client $client
     * @return void
     */
    public function deleteClient(Client $client): void
    {
        $this->clientRepository->delete($client);
    }

}
