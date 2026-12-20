<?php

namespace App\Entity;

use App\Repository\SituacaoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SituacaoRepository::class)]
class Situacao
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_sit')]
    private ?int $codSit = null;

    #[ORM\Column(length: 50, nullable: false)]
    private ?string $descricao = null;

    public function getCodSit(): ?int
    {
        return $this->codSit;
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
