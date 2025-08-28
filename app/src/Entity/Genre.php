<?php

/**
 * Genre entity.
 */

namespace App\Entity;

use App\Repository\GenreRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Class Genre.
 */
#[ORM\Entity(repositoryClass: GenreRepository::class)]
#[ORM\Table(name: 'genres')]
class Genre
{
    /**
     * Primary key.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Genre.
     */
    #[ORM\Column(length: 64)]
    private ?string $genre = null;

    /**
     * Getter for Id.
     *
     * @return int|null int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Getter for genre.
     *
     * @return string|null string|null
     */
    public function getGenre(): ?string
    {
        return $this->genre;
    }

    /**
     * Setter for Genre.
     *
     * @param string $genre string
     *
     * @return $this this
     */
    public function setGenre(string $genre): static
    {
        $this->genre = $genre;

        return $this;
    }
}
