<?php

namespace App\Entity;

use App\Repository\TipoMovimentoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TipoMovimentoRepository::class)]
class TipoMovimento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_tipo_mov')]
    private ?int $codTipoMov = null;

    #[ORM\Column(length: 200, nullable: false)]
    private ?string $descricao = null;

    public function getCodTipoMov(): ?int
    {
        return $this->codTipoMov;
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
}
