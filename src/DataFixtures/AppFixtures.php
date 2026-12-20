<?php

namespace App\DataFixtures;

use App\Entity\Assunto;
use App\Entity\Classe;
use App\Entity\Movimentacao;
use App\Entity\Parte;
use App\Entity\Polo;
use App\Entity\Processo;
use App\Entity\ProcessoParte;
use App\Entity\Situacao;
use App\Entity\TipoMovimento;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Classes processuais
        $classes = [
            'procedimento_comum' => 'Procedimento Comum Cível',
            'execucao' => 'Execução de Título Extrajudicial',
            'cumprimento' => 'Cumprimento de Sentença',
            'mandado_seguranca' => 'Mandado de Segurança',
            'acao_cobranca' => 'Ação de Cobrança',
        ];

        $classesSalvas = [];

        foreach ($classes as $chave => $descricao) {
            $classe = new Classe();
            $classe->setDescricao($descricao);

            $manager->persist($classe);
            $classesSalvas[$chave] = $classe;
        }

        // Assuntos
        $assuntos = [
            'indenizacao' => 'Indenização por Danos Morais',
            'contratos' => 'Rescisão Contratual',
            'consumidor' => 'Direito do Consumidor',
            'cobranca' => 'Cobrança de Dívida',
            'familia' => 'Direito de Família',
            'obrigacao' => 'Obrigação de Fazer',
            'servidor' => 'Direitos do Servidor Público',
            'propriedade' => 'Direito de Propriedade',
        ];

        $assuntosSalvos = [];

        foreach ($assuntos as $chave => $descricao) {
            $assunto = new Assunto();
            $assunto->setDescricao($descricao);

            $manager->persist($assunto);
            $assuntosSalvos[$chave] = $assunto;
        }

        // Situações
        $situacoes = [
            'andamento' => 'Em andamento',
            'aguardando' => 'Aguardando ato',
            'baixado' => 'Baixado',
            'suspenso' => 'Suspenso',
        ];

        $situacoesSalvas = [];

        foreach ($situacoes as $chave => $descricao) {
            $situacao = new Situacao();
            $situacao->setDescricao($descricao);

            $manager->persist($situacao);
            $situacoesSalvas[$chave] = $situacao;
        }

        // Polos processuais
        $polos = [
            'autor' => 'Autor',
            'reu' => 'Réu',
            'terceiro' => 'Terceiro',
            'interessado' => 'Interessado',
        ];

        $polosSalvos = [];

        foreach ($polos as $chave => $descricao) {
            $polo = new Polo();
            $polo->setDescricao($descricao);

            $manager->persist($polo);
            $polosSalvos[$chave] = $polo;
        }

        // Tipos de movimentação
        $tiposMovimento = [
            'despacho' => 'Despacho',
            'decisao' => 'Decisão',
            'sentenca' => 'Sentença',
            'juntada' => 'Juntada',
            'conclusao' => 'Conclusão',
        ];

        $tiposSalvos = [];

        foreach ($tiposMovimento as $chave => $descricao) {
            $tipo = new TipoMovimento();
            $tipo->setDescricao($descricao);

            $manager->persist($tipo);
            $tiposSalvos[$chave] = $tipo;
        }

        // Salva os registros auxiliares para garantir seus IDs.
        $manager->flush();

        // Processos fictícios
        $processos = [
            [
                'numero' => '1001234-56.2025.8.26.0001',
                'classe' => 'procedimento_comum',
                'assunto' => 'indenizacao',
                'situacao' => 'andamento',
                'distribuicao' => '2025-01-15',
                'descricao' => 'Ação de indenização por danos morais decorrentes de falha na prestação de serviço.',
                'partes' => [
                    ['nome' => 'Mariana Oliveira Santos', 'tipo' => 'PF', 'documento' => '111.111.111-11', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Empresa Alfa Serviços Ltda.', 'tipo' => 'PJ', 'documento' => '11.111.111/0001-11', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-01-15 10:00:00', 'tipo' => 'juntada', 'descricao' => 'Petição inicial e documentos protocolados.'],
                    ['data' => '2025-02-10 14:30:00', 'tipo' => 'despacho', 'descricao' => 'Determinada a citação da parte requerida.'],
                    ['data' => '2025-03-05 09:15:00', 'tipo' => 'conclusao', 'descricao' => 'Autos conclusos para análise judicial.'],
                ],
            ],
            [
                'numero' => '1002345-67.2025.8.26.0002',
                'classe' => 'execucao',
                'assunto' => 'cobranca',
                'situacao' => 'aguardando',
                'distribuicao' => '2025-02-03',
                'descricao' => 'Execução de título extrajudicial referente a dívida contratual.',
                'partes' => [
                    ['nome' => 'Comercial Beta Ltda.', 'tipo' => 'PJ', 'documento' => '22.222.222/0001-22', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Roberto Almeida Costa', 'tipo' => 'PF', 'documento' => '222.222.222-22', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-02-03 08:30:00', 'tipo' => 'juntada', 'descricao' => 'Execução distribuída com título e demonstrativo do débito.'],
                    ['data' => '2025-02-18 11:00:00', 'tipo' => 'despacho', 'descricao' => 'Expedido despacho para pagamento voluntário.'],
                    ['data' => '2025-03-10 15:20:00', 'tipo' => 'conclusao', 'descricao' => 'Aguardando apreciação do pedido de bloqueio.'],
                ],
            ],
            [
                'numero' => '1003456-78.2025.8.26.0003',
                'classe' => 'cumprimento',
                'assunto' => 'contratos',
                'situacao' => 'andamento',
                'distribuicao' => '2025-03-12',
                'descricao' => 'Cumprimento de sentença referente ao descumprimento de contrato.',
                'partes' => [
                    ['nome' => 'Lucas Ferreira Mendes', 'tipo' => 'PF', 'documento' => '333.333.333-33', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Construtora Gama Ltda.', 'tipo' => 'PJ', 'documento' => '33.333.333/0001-33', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-03-12 09:00:00', 'tipo' => 'juntada', 'descricao' => 'Pedido de cumprimento de sentença protocolado.'],
                    ['data' => '2025-04-02 13:45:00', 'tipo' => 'decisao', 'descricao' => 'Deferido o prosseguimento do cumprimento de sentença.'],
                    ['data' => '2025-04-15 10:10:00', 'tipo' => 'juntada', 'descricao' => 'Cálculos atualizados apresentados pela parte credora.'],
                ],
            ],
            [
                'numero' => '1004567-89.2025.8.26.0004',
                'classe' => 'mandado_seguranca',
                'assunto' => 'servidor',
                'situacao' => 'suspenso',
                'distribuicao' => '2025-04-08',
                'descricao' => 'Mandado de segurança relacionado a direito de servidor público.',
                'partes' => [
                    ['nome' => 'Fernanda Ribeiro Lima', 'tipo' => 'PF', 'documento' => '444.444.444-44', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Município de Exemplo', 'tipo' => 'PJ', 'documento' => '44.444.444/0001-44', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-04-08 10:20:00', 'tipo' => 'juntada', 'descricao' => 'Mandado de segurança protocolado.'],
                    ['data' => '2025-04-20 14:00:00', 'tipo' => 'decisao', 'descricao' => 'Analisado o pedido liminar.'],
                    ['data' => '2025-05-02 09:30:00', 'tipo' => 'despacho', 'descricao' => 'Processo suspenso até cumprimento de determinação.'],
                ],
            ],
            [
                'numero' => '1005678-90.2025.8.26.0005',
                'classe' => 'acao_cobranca',
                'assunto' => 'cobranca',
                'situacao' => 'baixado',
                'distribuicao' => '2025-05-14',
                'descricao' => 'Ação de cobrança de valores decorrentes de prestação de serviços.',
                'partes' => [
                    ['nome' => 'Oficina Delta Ltda.', 'tipo' => 'PJ', 'documento' => '55.555.555/0001-55', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'André Martins Souza', 'tipo' => 'PF', 'documento' => '555.555.555-55', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-05-14 08:00:00', 'tipo' => 'juntada', 'descricao' => 'Petição inicial protocolada.'],
                    ['data' => '2025-06-01 11:30:00', 'tipo' => 'sentenca', 'descricao' => 'Proferida sentença de procedência do pedido.'],
                    ['data' => '2025-06-20 16:00:00', 'tipo' => 'juntada', 'descricao' => 'Certificado o trânsito em julgado e arquivados os autos.'],
                ],
            ],
            [
                'numero' => '1006789-01.2025.8.26.0006',
                'classe' => 'procedimento_comum',
                'assunto' => 'consumidor',
                'situacao' => 'andamento',
                'distribuicao' => '2025-06-02',
                'descricao' => 'Ação de reparação por danos decorrentes de relação de consumo.',
                'partes' => [
                    ['nome' => 'Patrícia Gomes Rocha', 'tipo' => 'PF', 'documento' => '666.666.666-66', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Loja Épsilon Comércio Ltda.', 'tipo' => 'PJ', 'documento' => '66.666.666/0001-66', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-06-02 09:10:00', 'tipo' => 'juntada', 'descricao' => 'Petição inicial e comprovantes anexados.'],
                    ['data' => '2025-06-18 14:20:00', 'tipo' => 'despacho', 'descricao' => 'Determinada a apresentação de defesa.'],
                    ['data' => '2025-07-03 10:00:00', 'tipo' => 'juntada', 'descricao' => 'Contestação apresentada pela parte requerida.'],
                ],
            ],
            [
                'numero' => '1007890-12.2025.8.26.0007',
                'classe' => 'procedimento_comum',
                'assunto' => 'familia',
                'situacao' => 'aguardando',
                'distribuicao' => '2025-07-11',
                'descricao' => 'Ação relacionada a questões de direito de família.',
                'partes' => [
                    ['nome' => 'Camila Nunes Barros', 'tipo' => 'PF', 'documento' => '777.777.777-77', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Eduardo Nunes Barros', 'tipo' => 'PF', 'documento' => '888.888.888-88', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-07-11 10:00:00', 'tipo' => 'juntada', 'descricao' => 'Ação distribuída e documentos recebidos.'],
                    ['data' => '2025-07-25 13:00:00', 'tipo' => 'despacho', 'descricao' => 'Designada audiência de conciliação.'],
                    ['data' => '2025-08-05 09:00:00', 'tipo' => 'conclusao', 'descricao' => 'Autos aguardando providência para audiência.'],
                ],
            ],
            [
                'numero' => '1008901-23.2025.8.26.0008',
                'classe' => 'execucao',
                'assunto' => 'obrigacao',
                'situacao' => 'andamento',
                'distribuicao' => '2025-08-04',
                'descricao' => 'Execução de obrigação reconhecida em instrumento particular.',
                'partes' => [
                    ['nome' => 'Transportadora Zeta Ltda.', 'tipo' => 'PJ', 'documento' => '77.777.777/0001-77', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Paulo Henrique Dias', 'tipo' => 'PF', 'documento' => '999.999.999-99', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-08-04 08:45:00', 'tipo' => 'juntada', 'descricao' => 'Documentos da execução anexados.'],
                    ['data' => '2025-08-19 15:30:00', 'tipo' => 'despacho', 'descricao' => 'Determinada a intimação do executado.'],
                    ['data' => '2025-09-01 11:00:00', 'tipo' => 'decisao', 'descricao' => 'Autorizadas providências para satisfação da obrigação.'],
                ],
            ],
            [
                'numero' => '1009012-34.2025.8.26.0009',
                'classe' => 'cumprimento',
                'assunto' => 'indenizacao',
                'situacao' => 'baixado',
                'distribuicao' => '2025-09-09',
                'descricao' => 'Cumprimento de sentença em ação de indenização.',
                'partes' => [
                    ['nome' => 'Ricardo Alves Pinto', 'tipo' => 'PF', 'documento' => '123.123.123-12', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Seguradora Teta S.A.', 'tipo' => 'PJ', 'documento' => '88.888.888/0001-88', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-09-09 09:00:00', 'tipo' => 'juntada', 'descricao' => 'Requerimento de cumprimento de sentença recebido.'],
                    ['data' => '2025-09-23 10:30:00', 'tipo' => 'sentenca', 'descricao' => 'Reconhecida a satisfação da obrigação.'],
                    ['data' => '2025-10-01 16:10:00', 'tipo' => 'juntada', 'descricao' => 'Baixa definitiva e arquivamento do processo.'],
                ],
            ],
            [
                'numero' => '1010123-45.2025.8.26.0010',
                'classe' => 'mandado_seguranca',
                'assunto' => 'servidor',
                'situacao' => 'andamento',
                'distribuicao' => '2025-10-06',
                'descricao' => 'Mandado de segurança para análise de direito funcional.',
                'partes' => [
                    ['nome' => 'Juliana Castro Melo', 'tipo' => 'PF', 'documento' => '234.234.234-23', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Estado de São Paulo', 'tipo' => 'PJ', 'documento' => '99.999.999/0001-99', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-10-06 08:20:00', 'tipo' => 'juntada', 'descricao' => 'Petição inicial recebida.'],
                    ['data' => '2025-10-20 14:00:00', 'tipo' => 'decisao', 'descricao' => 'Pedido liminar analisado pelo juízo.'],
                    ['data' => '2025-11-03 09:45:00', 'tipo' => 'conclusao', 'descricao' => 'Autos conclusos para decisão.'],
                ],
            ],
            [
                'numero' => '1011234-56.2025.8.26.0011',
                'classe' => 'acao_cobranca',
                'assunto' => 'contratos',
                'situacao' => 'aguardando',
                'distribuicao' => '2025-11-12',
                'descricao' => 'Cobrança de valores previstos em contrato de prestação de serviços.',
                'partes' => [
                    ['nome' => 'Serviços Ômega Ltda.', 'tipo' => 'PJ', 'documento' => '10.101.010/0001-10', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Thiago Moreira Lopes', 'tipo' => 'PF', 'documento' => '345.345.345-34', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-11-12 10:00:00', 'tipo' => 'juntada', 'descricao' => 'Ação de cobrança protocolada.'],
                    ['data' => '2025-11-26 13:20:00', 'tipo' => 'despacho', 'descricao' => 'Determinada a citação da parte requerida.'],
                    ['data' => '2025-12-04 09:30:00', 'tipo' => 'conclusao', 'descricao' => 'Aguardando análise de manifestação.'],
                ],
            ],
            [
                'numero' => '1012345-67.2025.8.26.0012',
                'classe' => 'procedimento_comum',
                'assunto' => 'propriedade',
                'situacao' => 'suspenso',
                'distribuicao' => '2025-12-01',
                'descricao' => 'Ação envolvendo controvérsia sobre direito de propriedade.',
                'partes' => [
                    ['nome' => 'Sérgio Carvalho Reis', 'tipo' => 'PF', 'documento' => '456.456.456-45', 'advogado' => 'N', 'polo' => 'autor'],
                    ['nome' => 'Imobiliária Lambda Ltda.', 'tipo' => 'PJ', 'documento' => '12.121.212/0001-12', 'advogado' => 'N', 'polo' => 'reu'],
                ],
                'movimentos' => [
                    ['data' => '2025-12-01 09:15:00', 'tipo' => 'juntada', 'descricao' => 'Petição inicial e documentos de propriedade anexados.'],
                    ['data' => '2025-12-10 14:40:00', 'tipo' => 'despacho', 'descricao' => 'Solicitada complementação de documentos.'],
                    ['data' => '2025-12-18 11:10:00', 'tipo' => 'decisao', 'descricao' => 'Processo suspenso até apresentação da documentação.'],
                ],
            ],
        ];

        foreach ($processos as $dados) {
            $movimentos = $dados['movimentos'];
            $ultimoMovimento = end($movimentos);

            $processo = new Processo();
            $processo
                ->setNumeroProcesso($dados['numero'])
                ->setDataDistribuicao(new \DateTime($dados['distribuicao']))
                ->setDataUltimaMov(new \DateTime($ultimoMovimento['data']))
                ->setDescricao($dados['descricao'])
                ->setClasse($classesSalvas[$dados['classe']])
                ->setAssunto($assuntosSalvos[$dados['assunto']])
                ->setSituacao($situacoesSalvas[$dados['situacao']]);

            $manager->persist($processo);

            // Partes vinculadas ao processo
            foreach ($dados['partes'] as $dadosParte) {
                $parte = new Parte();
                $parte
                    ->setNome($dadosParte['nome'])
                    ->setTipo($dadosParte['tipo'])
                    ->setCpfCnpj($dadosParte['documento'])
                    ->setAdvogado($dadosParte['advogado']);

                $manager->persist($parte);

                $processoParte = new ProcessoParte();
                $processoParte
                    ->setProcesso($processo)
                    ->setParte($parte)
                    ->setPolo($polosSalvos[$dadosParte['polo']]);

                $manager->persist($processoParte);
            }

            // Histórico de movimentações
            foreach ($movimentos as $dadosMovimento) {
                $movimentacao = new Movimentacao();
                $movimentacao
                    ->setProcesso($processo)
                    ->setTipoMovimentacao($tiposSalvos[$dadosMovimento['tipo']])
                    ->setDataMovimentacao(new \DateTime($dadosMovimento['data']))
                    ->setDescricao($dadosMovimento['descricao']);

                $manager->persist($movimentacao);
            }
        }

        $manager->flush();
    }
}
