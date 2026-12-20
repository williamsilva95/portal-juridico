<?php

namespace App\Controller;

use App\Entity\Situacao;
use App\Repository\MovimentacaoRepository;
use App\Repository\ProcessoParteRepository;
use App\Repository\ProcessoRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProcessoController extends AbstractController
{
    #[Route('/processos', name: 'app_processos', methods: ['GET'])]
    public function index(
        Request $request,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository,
        ManagerRegistry $doctrine
    ): Response {
        $dados = $this->consultarProcessos(
            $request,
            $processoRepository,
            $processoParteRepository,
            $movimentacaoRepository
        );

        $situacoes = $doctrine->getRepository(Situacao::class)
            ->findBy([], ['descricao' => 'ASC']);

        return $this->render('processo/index.html.twig', [
            ...$dados,
            'situacoes' => $situacoes,
        ]);
    }

    #[Route(
        '/processos/buscar',
        name: 'app_processos_buscar',
        methods: ['GET']
    )]
    public function buscar(
        Request $request,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository
    ): JsonResponse {
        $dados = $this->consultarProcessos(
            $request,
            $processoRepository,
            $processoParteRepository,
            $movimentacaoRepository
        );

        return $this->json([
            'html' => $this->renderView(
                'processo/_resultados.html.twig',
                $dados
            ),
        ]);
    }

    #[Route(
        '/processos/{id}',
        name: 'app_processo_detalhes',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function detalhes(
        int $id,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository
    ): Response {
        $processo = $processoRepository->find($id);

        if (!$processo) {
            throw $this->createNotFoundException(
                'Processo não encontrado.'
            );
        }

        $partes = $processoParteRepository->findBy(
            ['processo' => $processo]
        );

        $movimentacoes = $movimentacaoRepository->findBy(
            ['processo' => $processo],
            ['dataMovimentacao' => 'DESC']
        );

        return $this->render('processo/detalhes.html.twig', [
            'processo' => $processo,
            'partes' => $partes,
            'movimentacoes' => $movimentacoes,
        ]);
    }

    #[Route(
        '/processos/{id}/painel',
        name: 'app_processo_painel',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function painel(
        int $id,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository
    ): JsonResponse {
        $processo = $processoRepository->find($id);

        if (!$processo) {
            throw $this->createNotFoundException(
                'Processo não encontrado.'
            );
        }

        $partes = $processoParteRepository->findBy(
            ['processo' => $processo]
        );

        $movimentacoes = $movimentacaoRepository->findBy(
            ['processo' => $processo],
            ['dataMovimentacao' => 'DESC']
        );

        return $this->json([
            'html' => $this->renderView(
                'processo/_detalhes_painel.html.twig',
                [
                    'processo' => $processo,
                    'partes' => $partes,
                    'movimentacoes' => $movimentacoes,
                ]
            ),
        ]);
    }

    private function consultarProcessos(
        Request $request,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository
    ): array {
        $numero = $this->valorTexto($request, 'numero');
        $parte = $this->valorTexto($request, 'parte');
        $situacaoId = $this->valorInteiro($request, 'situacao');
        $ordem = $this->valorTexto($request, 'ordem') ?: 'movimentacao';

        if (!in_array(
            $ordem,
            ['movimentacao', 'recentes', 'antigos', 'numero'],
            true
        )) {
            $ordem = 'movimentacao';
        }

        $processos = $processoRepository->buscarComFiltros(
            $numero,
            $parte,
            $situacaoId,
            null,
            $ordem
        );

        $relacionamentos = $processoParteRepository
            ->buscarPorProcessos($processos);

        $partesPorProcesso = [];

        foreach ($relacionamentos as $relacionamento) {
            $processoId = $relacionamento->getProcesso()->getId();

            $partesPorProcesso[$processoId][] = [
                'nome' => $relacionamento->getParte()->getNome(),
                'polo' => $relacionamento->getPolo()->getDescricao(),
            ];
        }

        $movimentacoes = $movimentacaoRepository
            ->buscarPorProcessos($processos);

        $ultimaMovimentacaoPorProcesso = [];

        foreach ($movimentacoes as $movimentacao) {
            $processoId = $movimentacao->getProcesso()->getId();

            if (isset($ultimaMovimentacaoPorProcesso[$processoId])) {
                continue;
            }

            $ultimaMovimentacaoPorProcesso[$processoId] = $movimentacao;
        }

        $indicadores = [
            'total' => count($processos),
            'andamento' => 0,
            'aguardando' => 0,
            'baixado' => 0,
        ];

        foreach ($processos as $processo) {
            $descricao = mb_strtolower(
                $processo->getSituacao()->getDescricao()
            );

            if (str_contains($descricao, 'andamento')) {
                $indicadores['andamento']++;
            } elseif (str_contains($descricao, 'aguardando')) {
                $indicadores['aguardando']++;
            } elseif (str_contains($descricao, 'baixado')) {
                $indicadores['baixado']++;
            }
        }

        return [
            'processos' => $processos,
            'partesPorProcesso' => $partesPorProcesso,
            'ultimaMovimentacaoPorProcesso' => $ultimaMovimentacaoPorProcesso,
            'indicadores' => $indicadores,
            'ordem' => $ordem,
        ];
    }

    private function valorTexto(Request $request, string $campo): string
    {
        $valor = $request->query->get($campo, '');

        return is_scalar($valor) ? trim((string) $valor) : '';
    }

    private function valorInteiro(Request $request, string $campo): ?int
    {
        $valor = $request->query->get($campo);

        if (!is_scalar($valor) || !ctype_digit((string) $valor)) {
            return null;
        }

        return (int) $valor;
    }
}
