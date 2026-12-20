<?php

namespace App\Entity;

use App\Repository\ProcessoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProcessoRepository::class)]
class Processo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $numeroProcesso = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dataDistribuicao = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $dataUltimaMov = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descricao = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_classe', referencedColumnName: 'cod_classe', nullable: false)]
    private ?Classe $classe = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_assunto', referencedColumnName: 'cod_assunto', nullable: false)]
    private ?Assunto $assunto = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'cod_sit', referencedColumnName: 'cod_sit', nullable: false)]
    private ?Situacao $situacao = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumeroProcesso(): ?string
    {
        return $this->numeroProcesso;
    }

    public function setNumeroProcesso(string $numeroProcesso): static
    {
        $this->numeroProcesso = $numeroProcesso;
        return $this;
    }

    public function getDataDistribuicao(): ?\DateTime
    {
        return $this->dataDistribuicao;
    }

    public function setDataDistribuicao(\DateTime $dataDistribuicao): static
    {
        $this->dataDistribuicao = $dataDistribuicao;
        return $this;
    }

    public function getDataUltimaMov(): ?\DateTime
    {
        return $this->dataUltimaMov;
    }

    public function setDataUltimaMov(?\DateTime $dataUltimaMov): static
    {
        $this->dataUltimaMov = $dataUltimaMov;
        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): static
    {
        $this->descricao = $descricao;
        return $this;
    }

    public function getClasse(): ?Classe
    {
        return $this->classe;
    }

    public function setClasse(Classe $classe): static
    {
        $this->classe = $classe;
        return $this;
    }

    public function getAssunto(): ?Assunto
    {
        return $this->assunto;
    }

    public function setAssunto(Assunto $assunto): static
    {
        $this->assunto = $assunto;
        return $this;
    }

    public function getSituacao(): ?Situacao
    {
        return $this->situacao;
    }

    public function setSituacao(Situacao $situacao): static
    {
        $this->situacao = $situacao;
        return $this;
    }
}
