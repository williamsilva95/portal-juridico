<?php

namespace App\Entity;

use App\Repository\ParteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParteRepository::class)]
class Parte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $nome = null;

    #[ORM\Column(type: 'string', length: 2, options: ['fixed' => true])]
    private ?string $tipo = null;

    #[ORM\Column(length: 20)]
    private ?string $cpfCnpj = null;

    #[ORM\Column(type: 'string', length: 1, options: ['fixed' => true])]
    private ?string $advogado = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): ?string
    {
        return $this->nome;
    }

    public function setNome(string $nome): static
    {
        $this->nome = $nome;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getCpfCnpj(): ?string
    {
        return $this->cpfCnpj;
    }

    public function setCpfCnpj(string $cpfCnpj): static
    {
        $this->cpfCnpj = $cpfCnpj;

        return $this;
    }

    public function getAdvogado(): ?string
    {
        return $this->advogado;
    }

    public function setAdvogado(string $advogado): static
    {
        $this->advogado = $advogado;

        return $this;
    }
}
