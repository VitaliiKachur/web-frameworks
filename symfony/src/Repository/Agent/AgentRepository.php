<?php

namespace App\Repository\Agent;

use App\Entity\Agent\Agent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Agent>
 */
class AgentRepository extends ServiceEntityRepository
{

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Agent::class);
    }

    /**
     * @param Agent $agent
     * @return Agent
     */
    public function persist(Agent $agent): Agent
    {
        $this->getEntityManager()->persist($agent);

        return $agent;
    }

    /**
     * @param Agent $agent
     * @param bool $isPersist
     * @return Agent
     */
    public function save(Agent $agent, bool $isPersist = true): Agent
    {
        if ($isPersist) {
            $this->persist($agent);
        }

        $this->getEntityManager()->flush();

        return $agent;
    }

    /**
     * @param Agent $agent
     * @return void
     */
    public function delete(Agent $agent): void
    {
        $this->getEntityManager()->remove($agent);
        $this->getEntityManager()->flush();
    }

}
