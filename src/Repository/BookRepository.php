<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * Recherche tous les livres actifs + filtre simple sur titre/auteur.
     */
    public function searchActiveBooks(?string $q): array
    {
        $qb = $this->createQueryBuilder('b')
            ->andWhere('b.isActive = :active')
            ->setParameter('active', true)
            ->orderBy('b.title', 'ASC');

        if ($q) {
            $qb->andWhere('LOWER(b.title) LIKE :q OR LOWER(b.author) LIKE :q')
               ->setParameter('q', '%'.mb_strtolower($q).'%');
        }

        return $qb->getQuery()->getResult();
    }
}
