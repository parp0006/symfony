<?php

namespace App\Controller;

use App\Entity\Advertisement;
use App\Repository\AdvertisementRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/advertisement')]
class AdvertisementController extends AbstractController
{
    #[Route('', name: 'app_advertisement_index', methods: ['GET'])]
    public function index(
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $query = $advertisementRepository->queryAllOrderedByDateWithCategory();

        $advertisements = $paginator->paginate(
            $query,
            $page,
            15
        );

        return $this->render('advertisement/index.html.twig', [
            'advertisements' => $advertisements,
        ]);
    }

    #[Route('/{id}', name: 'app_advertisement_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(
        #[MapEntity(expr: 'repository.findOneWithCategory(id)')]
        Advertisement $advertisement,
    ): Response {
        return $this->render('advertisement/show.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_advertisement_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(
        #[MapEntity(expr: 'repository.findOneWithCategory(id)')]
        Advertisement $advertisement,
    ): Response {
        return $this->render('advertisement/edit.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }
}
