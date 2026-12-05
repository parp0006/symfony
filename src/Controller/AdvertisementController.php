<?php

namespace App\Controller;

use App\Entity\Advertisement;
use App\Form\AdvertisementType;
use App\Repository\AdvertisementRepository;
use App\Security\Voter\AdvertisementVoter;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdvertisementController extends AbstractController
{
    #[Route('/advertisement', name: 'app_advertisement', methods: ['GET'])]
    public function index(
        AdvertisementRepository $advertisementRepository,
        PaginatorInterface $paginator,
        #[MapQueryParameter] int $page = 1,
        #[MapQueryParameter] string $search = '',
    ): Response {
        $search = trim($search);

        $advertisements = $paginator->paginate(
            $advertisementRepository->queryAllOrderedByDateWithCategory($search),
            $page,
            15,
        );

        return $this->render('advertisement/index.html.twig', [
            'advertisements' => $advertisements,
            'title' => '' === $search ? 'Liste des annonces' : sprintf('Recherche : « %s »', $search),
        ]);
    }

    #[Route(
        '/advertisement/{id<\d+>}',
        name: 'app_advertisement_show',
        methods: ['GET'],
    )]
    public function show(
        #[MapEntity(expr: 'repository.findOneWithCategoryAndOwner(id)')]
        Advertisement $advertisement,
    ): Response {
        return $this->render('advertisement/show.html.twig', [
            'advertisement' => $advertisement,
        ]);
    }

    #[Route('/advertisement/new', name: 'app_advertisement_new', methods: ['GET', 'POST'])]
    #[IsGranted('IS_AUTHENTICATED')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        $advertisement = new Advertisement();

        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($advertisement);
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement');
        }

        return $this->render('advertisement/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route(
        '/advertisement/{id<\d+>}/edit',
        name: 'app_advertisement_edit',
        methods: ['GET', 'POST'],
    )]
    #[IsGranted(AdvertisementVoter::EDIT, 'advertisement')]
    public function edit(
        Request $request,
        #[MapEntity(expr: 'repository.findOneWithCategoryAndOwner(id)')]
        Advertisement $advertisement,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(AdvertisementType::class, $advertisement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_advertisement_show', [
                'id' => $advertisement->getId(),
            ]);
        }

        return $this->render('advertisement/edit.html.twig', [
            'form' => $form,
            'advertisement' => $advertisement,
        ]);
    }

    #[Route(
        '/advertisement/{id<\d+>}',
        name: 'app_advertisement_delete',
        methods: ['POST'],
    )]
    #[IsGranted(AdvertisementVoter::DELETE, 'advertisement')]
    public function delete(
        Request $request,
        #[MapEntity] Advertisement $advertisement,
        EntityManagerInterface $entityManager,
    ): Response {
        $submittedToken = $request->getPayload()->get('_token');
        if ($this->isCsrfTokenValid('delete'.$advertisement->getId(), $submittedToken)) {
            $entityManager->remove($advertisement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_advertisement');
    }
}
