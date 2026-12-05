<?php

namespace App\Repository;

use App\Entity\Advertisement;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Advertisement>
 */
class AdvertisementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Advertisement::class);
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryAllOrderedByDateWithCategory(string $search = ''): Query
    {
        $queryBuilder = $this->createQueryBuilder('a')
            ->addSelect('c')
            ->innerJoin('a.category', 'c')
            ->orderBy('a.createdAt', 'DESC');

        if ('' !== $search) {
            $queryBuilder
                ->andWhere('LOWER(a.title) LIKE :search OR LOWER(a.description) LIKE :search')
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        /** @var Query<int, Advertisement> $query */
        $query = $queryBuilder->getQuery();

        return $query;
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryByCategoryOrderedByDateWithCategory(Category $category): Query
    {
        /** @var Query<int, Advertisement> $query */
        $query = $this->createQueryBuilder('a')
            ->leftJoin('a.category', 'c')
            ->addSelect('c')
            ->where('a.category = :category')
            ->setParameter('category', $category)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();

        return $query;
    }

    /**
     * @return Query<int, Advertisement>
     */
    public function queryByOwnerOrderedByDateWithCategory(User $owner): Query
    {
        /** @var Query<int, Advertisement> $query */
        $query = $this->createQueryBuilder('a')
            ->leftJoin('a.category', 'c')
            ->addSelect('c')
            ->where('a.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();

        return $query;
    }

    public function findOneWithCategoryAndOwner(int $id): ?Advertisement
    {
        /** @var Advertisement|null $advertisement */
        $advertisement = $this->createQueryBuilder('a')
            ->leftJoin('a.category', 'c')
            ->addSelect('c')
            ->leftJoin('a.owner', 'o')
            ->addSelect('o')
            ->where('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();

        return $advertisement;
    }
}
