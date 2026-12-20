<?php

namespace App\Repository;

use App\Entity\Processo;
use App\Entity\ProcessoParte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProcessoParteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProcessoParte::class);
    }

    public function buscarPorProcessos(array $processos): array
    {
        if (empty($processos)) {
            return [];
        }

        return $this->createQueryBuilder('pp')
            ->innerJoin('pp.parte', 'parte')
            ->addSelect('parte')
            ->innerJoin('pp.polo', 'polo')
            ->addSelect('polo')
            ->where('pp.processo IN (:processos)')
            ->setParameter('processos', $processos)
            ->orderBy('parte.nome', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
