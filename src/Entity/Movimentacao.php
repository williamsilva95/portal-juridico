<?php

namespace App\Entity;

use App\Repository\MovimentacaoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MovimentacaoRepository::class)]
class Movimentacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $dataMovimentacao = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descricao = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'processo_id', nullable: false)]
    private ?Processo $processo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_tipo_mov', referencedColumnName: 'cod_tipo_mov', nullable: false)]
    private ?TipoMovimento $tipoMovimentacao = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDataMovimentacao(): ?\DateTime
    {
        return $this->dataMovimentacao;
    }

    public function setDataMovimentacao(\DateTime $dataMovimentacao): static
    {
        $this->dataMovimentacao = $dataMovimentacao;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }

    public function getProcesso(): ?Processo
    {
        return $this->processo;
    }

    public function setProcesso(Processo $processo): static
    {
        $this->processo = $processo;

        return $this;
    }

    public function getTipoMovimentacao(): ?TipoMovimento
    {
        return $this->tipoMovimentacao;
    }

    public function setTipoMovimentacao(TipoMovimento $tipoMovimentacao): static
    {
        $this->tipoMovimentacao = $tipoMovimentacao;

        return $this;
    }
}
