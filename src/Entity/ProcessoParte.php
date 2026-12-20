<?php

namespace App\Entity;

use App\Repository\ProcessoParteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoParteRepository::class)]
class ProcessoParte
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'processo_id', nullable: false)]
    private ?Processo $processo = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'parte_id', nullable: false)]
    private ?Parte $parte = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_polo', referencedColumnName: 'cod_polo', nullable: false)]
    private ?Polo $polo = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getParte(): ?Parte
    {
        return $this->parte;
    }

    public function setParte(Parte $parte): static
    {
        $this->parte = $parte;
        return $this;
    }

    public function getPolo(): ?Polo
    {
        return $this->polo;
    }

    public function setPolo(Polo $polo): static
    {
        $this->polo = $polo;
        return $this;
    }
}
