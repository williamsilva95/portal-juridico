<?php

namespace App\Controller;

use App\Repository\MovimentacaoRepository;
use App\Repository\ProcessoParteRepository;
use App\Repository\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'app_favoritos', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('processo/favoritos.html.twig');
    }

    #[Route(
        '/favoritos/buscar',
        name: 'app_favoritos_buscar',
        methods: ['GET']
    )]
    public function buscar(
        Request $request,
        ProcessoRepository $processoRepository,
        ProcessoParteRepository $processoParteRepository,
        MovimentacaoRepository $movimentacaoRepository
    ): JsonResponse {
        $ids = $request->query->all('ids');

        $ids = array_values(array_unique(array_filter(
            $ids,
            fn ($id) => is_scalar($id) && ctype_digit((string) $id)
        )));

        $processos = [];

        if (!empty($ids)) {
            $encontrados = $processoRepository->findBy([
                'id' => array_map('intval', $ids),
            ]);

            $processosPorId = [];

            foreach ($encontrados as $processo) {
                $processosPorId[$processo->getId()] = $processo;
            }

            foreach ($ids as $id) {
                if (isset($processosPorId[(int) $id])) {
                    $processos[] = $processosPorId[(int) $id];
                }
            }
        }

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

        return $this->json([
            'html' => $this->renderView(
                'processo/_resultados.html.twig',
                [
                    'processos' => $processos,
                    'partesPorProcesso' => $partesPorProcesso,
                    'ultimaMovimentacaoPorProcesso' => $ultimaMovimentacaoPorProcesso,
                    'indicadores' => $indicadores,
                    'ordem' => 'movimentacao',
                    'modoFavoritos' => true,
                ]
            ),
        ]);
    }
}
