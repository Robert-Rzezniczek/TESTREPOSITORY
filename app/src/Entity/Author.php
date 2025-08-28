<?php

/**
 * Author entity.
 */

namespace App\Entity;

use App\Repository\AuthorRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Class Author.
 */
#[ORM\Entity(repositoryClass: AuthorRepository::class)]
#[ORM\Table(name: 'authors')]
class Author
{
    /**
     * Primary key.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Firstname.
     */
    #[ORM\Column(length: 128)]
    private ?string $firstName = null;

    /**
     * Lastname.
     */
    #[ORM\Column(length: 128)]
    private ?string $lastName = null;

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
     * Getter for Firstname.
     *
     * @return string|null string|null
     */
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    /**
     * Setter for firstname.
     *
     * @param string $firstName string
     *
     * @return $this this
     */
    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    /**
     * Getter for lastname.
     *
     * @return string|null string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * Setter for lastname.
     *
     * @param string $lastName string
     *
     * @return $this this
     */
    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }
}
