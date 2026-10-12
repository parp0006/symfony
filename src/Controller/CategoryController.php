<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\AdvertisementRepository;
use App\Repository\CategoryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/category')]
final class CategoryController extends AbstractController
{
    #[Route('', name: 'app_category_index', methods: ['GET'])]
    public function index(
        CategoryRepository $categoryRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $categories = $paginator->paginate(
            $categoryRepository->queryAllOrderedByName(),
            $page,
            15,
        );

        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/{id<\d+>}', name: 'app_category_show', methods: ['GET'])]
    public function show(
        #[MapEntity] Category $category,
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryByCategoryOrderedByDateWithCategory($category),
            $page,
            15,
        );

        return $this->render('category/show.html.twig', [
            'category' => $category,
            'advertisements' => $advertisements,
        ]);
    }
}
