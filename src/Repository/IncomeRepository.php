<?php

namespace App\Repository;

use App\Dto\IncomeFilter;
use App\Entity\Income;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Tools\Pagination\OffsetPaginator;
use Doctrine\ORM\Tools\Pagination\Window;
use Doctrine\ORM\Tools\Pagination\WindowPage;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Income>
 */
class IncomeRepository extends ServiceEntityRepository
{
    public const PER_PAGE = 10;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Income::class);
    }

    /**
     * get the total amount of all incomes
     *
     * @return string
     */
    public function findTotalAmounts(User $owner): string
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.amount),0) AS total')
            ->where('r.owner = :owner')
            ->setParameter('owner', $owner)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @return WindowPage<Income>
     */
    public function findByFilter(User $owner, IncomeFilter $filter): WindowPage
    {
        $qb = $this->createQueryBuilder('i')
            ->where('i.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('i.receivedAt', "DESC")
            ->addOrderBy('i.id', 'DESC');

        if ($filter->month) {
            $from = \DateTimeImmutable::createFromFormat('!Y-m', $filter->month);
            $to = $from->modify('+1 month');
            $qb->andWhere('i.receivedAt >= :from')
                ->andWhere('i.receivedAt < :to')
                ->setParameter('from', $from, Types::DATE_IMMUTABLE)
                ->setParameter('to', $to, Types::DATE_IMMUTABLE);
        }

        return (new OffsetPaginator(fetchJoinCollection: false))
            ->paginate($qb, Window::fromPageNumberAndSize($filter->page, self::PER_PAGE));
    }

    //    /**
    //     * @return Income[] Returns an array of Income objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Income
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
