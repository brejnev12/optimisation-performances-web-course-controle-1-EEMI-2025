<?php

namespace App\Entity;

use App\Repository\ModelesFilesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModelesFilesRepository::class)]
class ModelesFiles
{
    #[ORM\Id]
    #[ORM\Column]
    private ?string $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'modeles_id', referencedColumnName: 'id', nullable: false)]
    private ?Modeles $modele = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'directus_files_id', referencedColumnName: 'id', nullable: false)]
    private ?DirectusFiles $directusFile = null;

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getModele(): ?Modeles
    {
        return $this->modele;
    }

    public function setModele(?Modeles $modele): static
    {
        $this->modele = $modele;
        return $this;
    }

    public function getDirectusFile(): ?DirectusFiles
    {
        return $this->directusFile;
    }

    public function setDirectusFile(?DirectusFiles $directusFile): static
    {
        $this->directusFile = $directusFile;
        return $this;
    }
}
