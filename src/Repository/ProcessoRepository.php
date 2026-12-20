<?php

namespace App\Repository;

use App\Entity\Movimentacao;
use App\Entity\Processo;
use App\Entity\ProcessoParte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    public function buscarComFiltros(
        ?string $numero,
        ?string $parte,
        ?int $situacaoId,
        ?int $classeId,
        string $ordem = 'movimentacao'
    ): array {
        $queryBuilder = $this->createQueryBuilder('p');

        if ($numero !== null && $numero !== '') {
            $queryBuilder
                ->andWhere('p.numeroProcesso LIKE :numero')
                ->setParameter('numero', '%' . $numero . '%');
        }

        if ($parte !== null && $parte !== '') {
            $subQuery = $this->getEntityManager()->createQueryBuilder()
                ->select('1')
                ->from(ProcessoParte::class, 'pp')
                ->innerJoin('pp.parte', 'parte')
                ->where('pp.processo = p')
                ->andWhere(
                    'LOWER(parte.nome) LIKE :parte
                    OR parte.cpfCnpj LIKE :parte'
                );

            $queryBuilder
                ->andWhere($queryBuilder->expr()->exists($subQuery->getDQL()))
                ->setParameter('parte', '%' . mb_strtolower($parte) . '%');
        }

        if ($situacaoId !== null) {
            $queryBuilder
                ->andWhere('IDENTITY(p.situacao) = :situacao')
                ->setParameter('situacao', $situacaoId);
        }

        if ($classeId !== null) {
            $queryBuilder
                ->andWhere('IDENTITY(p.classe) = :classe')
                ->setParameter('classe', $classeId);
        }

        switch ($ordem) {
            case 'antigos':
                $queryBuilder->orderBy('p.dataDistribuicao', 'ASC');
                break;

            case 'numero':
                $queryBuilder->orderBy('p.numeroProcesso', 'ASC');
                break;

            case 'recentes':
                $queryBuilder->orderBy('p.dataDistribuicao', 'DESC');
                break;

            case 'movimentacao':
            default:
                $queryBuilder
                    ->leftJoin(
                        Movimentacao::class,
                        'm',
                        'WITH',
                        'm.processo = p'
                    )
                    ->groupBy('p.id')
                    ->orderBy('MAX(m.dataMovimentacao)', 'DESC')
                    ->addOrderBy('p.dataDistribuicao', 'DESC');
                break;
        }

        return $queryBuilder
            ->getQuery()
            ->getResult();
    }

    public function contarPorSituacao(): array
    {
        return $this->getEntityManager()
            ->createQueryBuilder()
            ->select('s.descricao AS descricao, COUNT(p.id) AS total')
            ->from(Processo::class, 'p')
            ->innerJoin('p.situacao', 's')
            ->groupBy('s.codSit, s.descricao')
            ->orderBy('s.descricao', 'ASC')
            ->getQuery()
            ->getArrayResult();
    }
}
