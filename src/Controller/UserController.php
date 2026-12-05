<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\AdvertisementRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/user')]
final class UserController extends AbstractController
{
    #[Route('/{id<\d+>}/advertisements', name: 'app_user_advertisements', methods: ['GET'])]
    public function advertisements(
        #[MapEntity] User $user,
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
    ): Response {
        $advertisements = $paginator->paginate(
            $advertisementRepository->queryByOwnerOrderedByDateWithCategory($user),
            $page,
            15,
        );

        return $this->render('user/advertisements.html.twig', [
            'user' => $user,
            'advertisements' => $advertisements,
        ]);
    }
}
