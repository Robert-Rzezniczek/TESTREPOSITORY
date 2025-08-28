<?php

/**
 * Book Repository.
 */

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Class BookRepository.
 *
 * @extends ServiceEntityRepository<Book> ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    /**
     * Construct.
     *
     * @param ManagerRegistry $registry ManagerRegistry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Query all records.
     *
     * @return QueryBuilder Query builder
     */
    public function queryAll(): QueryBuilder
    {
        return $this->createQueryBuilder('book')
            ->select(
                'partial book.{id, title, totalPages, publishedYear}',
                'partial genre.{id, genre}',
                'partial author.{id, firstName, lastName}',
                'partial publisher.{id, name}'
            )
            ->join('book.genre', 'genre')
            ->join('book.authors', 'author')
            ->join('book.publisher', 'publisher');
    }

    /**
     * Save entity.
     *
     * @param Book $book Task entity
     */
    public function save(Book $book): void
    {
        $this->getEntityManager()->persist($book);
        $this->getEntityManager()->flush();
    }

    //    /**
    //     * @return Book[] Returns an array of Book objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('b.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Book
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }


    //    /**
    //     * Query Builder.
    //     *
    //     * @return QueryBuilder QueryBuilder
    //     */
    //    public function queryAll(): QueryBuilder
    //    {
    //        return $this->createQueryBuilder('book')
    //            ->select(
    //                'partial book.{id, title, totalPages, publishedYear}',
    //                'publisher',
    //                'author',
    //                'genre'
    //            )
    //            ->join('book.publisher', 'publisher')
    //            ->join('book.authors', 'author')
    //            ->join('book.genre', 'genre');
    //    }
}
