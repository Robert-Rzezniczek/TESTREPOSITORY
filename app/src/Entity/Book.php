<?php

/**
 * Book entity.
 */

namespace App\Entity;

use App\Repository\BookRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Class Book.
 */
#[ORM\Entity(repositoryClass: BookRepository::class)]
#[ORM\Table(name: 'books')]
class Book
{
    /**
     * Primary key.
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Title.
     */
    #[ORM\Column(length: 255)]
    #[Assert\Type('string')]
    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 255)]
    private ?string $title = null;

    /**
     * Total pages.
     */
    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Range(min:20, max:3600)]
    private ?int $totalPages = null;

    /**
     * Published year.
     */
    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Range(min:1750)]
    private ?int $publishedYear = null;

    /**
     * Authors collection.
     *
     * @var Collection<int, Author> Collection<int, Author>
     */
    #[ORM\ManyToMany(targetEntity: Author::class, fetch: 'EXTRA_LAZY')]
    #[ORM\JoinTable(name: 'books_authors')]
    #[Assert\NotBlank]
    #[Assert\Count(min:1)]
    private Collection $authors;

    /**
     * Genre.
     */
    #[ORM\ManyToOne(targetEntity: Genre::class, fetch: 'EXTRA_LAZY')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Genre $genre = null;

    /**
     * Publisher.
     */
    #[ORM\ManyToOne(targetEntity: Publisher::class, fetch: 'EXTRA_LAZY')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull]
    private ?Publisher $publisher = null;

    /**
     * Construct.
     */
    public function __construct()
    {
        $this->authors = new ArrayCollection();
    }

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
     * Getter for Title.
     *
     * @return string|null string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * Setter for Title.
     *
     * @param string $title string
     *
     * @return $this this
     */
    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Getter for TotalPages.
     *
     * @return int|null int|null
     */
    public function getTotalPages(): ?int
    {
        return $this->totalPages;
    }

    /**
     * Setter for TotalPages.
     *
     * @param int $totalPages int
     *
     * @return $this this
     */
    public function setTotalPages(int $totalPages): static
    {
        $this->totalPages = $totalPages;

        return $this;
    }

    /**
     * Getter PublishedYear.
     *
     * @return int|null int|null
     */
    public function getPublishedYear(): ?int
    {
        return $this->publishedYear;
    }

    /**
     * Setter for PublishedYear.
     *
     * @param int $publishedYear int
     *
     * @return $this this
     */
    public function setPublishedYear(int $publishedYear): static
    {
        $this->publishedYear = $publishedYear;

        return $this;
    }

    /**
     * Getter for Authors collection.
     *
     * @return Collection<int, Author> Collection<int, Author>
     */
    public function getAuthors(): Collection
    {
        return $this->authors;
    }

    /**
     * Adder for Authors.
     *
     * @param Author $author Author
     *
     * @return $this this
     */
    public function addAuthor(Author $author): static
    {
        if (!$this->authors->contains($author)) {
            $this->authors->add($author);
        }

        return $this;
    }

    /**
     * Remover for Author.
     *
     * @param Author $author Author
     *
     * @return $this this
     */
    public function removeAuthor(Author $author): static
    {
        $this->authors->removeElement($author);

        return $this;
    }

    /**
     * Getter for genre.
     *
     * @return Genre|null Genre|null
     */
    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    /**
     * Setter for Genre.
     *
     * @param Genre|null $genre Genre|null
     *
     * @return $this this
     */
    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    /**
     * Getter for Publisher.
     *
     * @return Publisher|null Publisher|null
     */
    public function getPublisher(): ?Publisher
    {
        return $this->publisher;
    }

    /**
     * Setter for Publisher.
     *
     * @param Publisher|null $publisher Publisher|null
     *
     * @return $this this
     */
    public function setPublisher(?Publisher $publisher): static
    {
        $this->publisher = $publisher;

        return $this;
    }
}
