<?php

namespace App\Entity;

use App\Repository\PoloRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PoloRepository::class)]
class Polo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'cod_polo')]
    private ?int $codPolo = null;

    #[ORM\Column(length: 50, nullable: false)]
    private ?string $descricao = null;

    public function getCodPolo(): ?int
    {
        return $this->codPolo;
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
