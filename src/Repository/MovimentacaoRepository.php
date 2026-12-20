<?php

namespace App\Repository;

use App\Entity\Movimentacao;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movimentacao>
 */
class MovimentacaoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movimentacao::class);
    }

    public function buscarPorProcessos(array $processos): array
    {
        if (empty($processos)) {
            return [];
        }

        return $this->createQueryBuilder('m')
            ->addSelect('tipo')
            ->innerJoin('m.tipoMovimentacao', 'tipo')
            ->where('m.processo IN (:processos)')
            ->setParameter('processos', $processos)
            ->orderBy('m.dataMovimentacao', 'DESC')
            ->addOrderBy('m.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
