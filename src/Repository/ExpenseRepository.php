<?php

namespace App\Repository;

use App\Dto\ExpenseFilter;
use App\Entity\Expense;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Tools\Pagination\OffsetPaginator;
use Doctrine\ORM\Tools\Pagination\Window;
use Doctrine\ORM\Tools\Pagination\WindowPage;

/**
 * @extends ServiceEntityRepository<Expense>
 */
class ExpenseRepository extends ServiceEntityRepository
{
    public const PER_PAGE = 10;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Expense::class);
    }


    /**
     * @return Expense[]
     */
    public function findByAmountAtMost(string $amount): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.amount  <= :amount')
            ->orderBy('r.amount', 'DESC')
            ->setParameter('amount', $amount)
            ->getQuery()
            ->getResult();
    }

    /**
     * get the total amount of all expenses
     *
     * @return string
     */
    public function findTotalAmounts(User $owner): string
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.amount), 0) AS total')
            ->where('r.owner = :owner')
            ->setParameter('owner', $owner)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findTotalsByCategory(User $owner): array
    {
        return $this->createQueryBuilder('r')
            ->select("COALESCE(c.name, 'No category') AS category", 'SUM(r.amount) AS total')
            ->leftJoin('r.category', 'c')
            ->where('r.owner = :owner')
            ->groupBy('c.id, c.name')
            ->orderBy('total', 'DESC')
            ->setParameter('owner', $owner)
            ->getQuery()
            ->getArrayResult();
    }

    public function findTotalBetween(User $owner, \DateTimeImmutable $from, \DateTimeImmutable $to): string
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.amount),0) AS total')
            ->where('r.owner = :owner')
            ->andWhere('r.spentAt >= :from')
            ->andWhere('r.spentAt < :to')
            ->setParameter('owner', $owner)
            ->setParameter('from', $from, Types::DATE_IMMUTABLE)
            ->setParameter('to', $to, Types::DATE_IMMUTABLE)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return WindowPage<Expense>
     */
    public function findByFilter(User $owner, ExpenseFilter $filter): WindowPage
    {
        $qb = $this->createQueryBuilder('e')
            ->where('e.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('e.spentAt', 'DESC')
            ->addOrderBy('e.id', 'DESC');

        if ($filter->category) {
            $qb->andWhere('e.category = :category')
                ->setParameter('category', $filter->category);
        }

        if ($filter->month) {
            $from = \DateTimeImmutable::createFromFormat('!Y-m', $filter->month);
            $to = $from->modify('+1 month');
            $qb->andWhere('e.spentAt >= :from')
                ->andWhere('e.spentAt < :to')
                ->setParameter('from', $from, Types::DATE_IMMUTABLE)
                ->setParameter('to', $to, Types::DATE_IMMUTABLE);
        }

        return (new OffsetPaginator(fetchJoinCollection: false))
            ->paginate($qb, Window::fromPageNumberAndSize($filter->page, self::PER_PAGE));
    }




    //    /**
    //     * @return Expense[] Returns an array of Expense objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Expense
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
