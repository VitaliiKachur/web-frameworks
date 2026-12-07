<?php

namespace App\Repository\Client;

use App\Entity\Client\Client;
use App\Repository\BaseRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends BaseRepository<Client>
 */
class ClientRepository extends BaseRepository
{

    public const FIELDS = [
        'id'        => ['id', self::TYPE_EQUAL],
        'firstName' => ['firstName', self::TYPE_LIKE],
        'lastName'  => ['lastName', self::TYPE_LIKE],
        'email'     => ['email', self::TYPE_LIKE],
        'phone'     => ['phone', self::TYPE_LIKE],
        'birthDate' => ['birthDate', self::TYPE_BETWEEN]
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    /**
     * @param Client $client
     * @return Client
     */
    public function persist(Client $client): Client
    {
        $this->getEntityManager()->persist($client);

        return $client;
    }

    /**
     * @param Client $client
     * @param bool $isPersist
     * @return Client
     */
    public function save(Client $client, bool $isPersist = true): Client
    {
        if ($isPersist) {
            $this->persist($client);
        }

        $this->getEntityManager()->flush();

        return $client;
    }

    /**
     * @param Client $client
     * @return void
     */
    public function delete(Client $client): void
    {
        $this->getEntityManager()->remove($client);
        $this->getEntityManager()->flush();
    }

}
