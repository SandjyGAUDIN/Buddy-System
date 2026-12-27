<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Sortie;
use App\Form\SortieType;
use App\Repository\SortieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/sortie')]
class SortieController extends AbstractController
{
    #[Route('/', name: 'app_sortie_index', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(SortieRepository $sortieRepository): Response
    {
        // On trie par date pour afficher les prochaines sorties en premier
        return $this->render('sortie/index.html.twig', [
            'sorties' => $sortieRepository->findBy([], ['dateSortie' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'app_sortie_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();

        // SÉCURITÉ : Vérifier que c'est bien un Étudiant (Local ou International)
        if (!$user instanceof Etudiant) {
            $this->addFlash('danger', 'Seuls les étudiants peuvent organiser des sorties !');
            return $this->redirectToRoute('app_sortie_index');
        }

        $sortie = new Sortie();
        $sortie->setEtudiant($user); // On associe la sortie à l'étudiant connecté

        $form = $this->createForm(SortieType::class, $sortie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sortie);
            $entityManager->flush();

            $this->addFlash('success', 'Votre sortie a bien été publiée !');
            return $this->redirectToRoute('app_sortie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sortie/new.html.twig', [
            'sortie' => $sortie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_sortie_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, Sortie $sortie, EntityManagerInterface $entityManager): Response
    {
        // SÉCURITÉ : Seul l'organisateur (propriétaire) peut modifier
        if ($sortie->getEtudiant() !== $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas modifier la sortie d\'un autre étudiant.');
            return $this->redirectToRoute('app_sortie_index');
        }

        $form = $this->createForm(SortieType::class, $sortie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'La sortie a été mise à jour.');

            return $this->redirectToRoute('app_sortie_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sortie/edit.html.twig', [
            'sortie' => $sortie,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sortie_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, Sortie $sortie, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$sortie->getId(), $request->request->get('_token'))) {
            // SÉCURITÉ : Seul l'organisateur peut supprimer
            if ($sortie->getEtudiant() === $this->getUser()) {
                $entityManager->remove($sortie);
                $entityManager->flush();
                $this->addFlash('success', 'Sortie annulée avec succès.');
            } else {
                $this->addFlash('danger', 'Action non autorisée.');
            }
        }

        return $this->redirectToRoute('app_sortie_index', [], Response::HTTP_SEE_OTHER);
    }
}
