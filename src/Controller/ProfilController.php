<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Famille;
use App\Form\HobbiesType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_REMEMBERED')]
final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'app_profil')]
    public function index(): Response
    {
        return $this->render('profil/index.html.twig', [
            'controller_name' => 'ProfilController',
        ]);
    }

    #[Route('/profil/hobbies', name: 'app_profil_hobbies')]
    public function modifyHobbies(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Etudiant) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(HobbiesType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Hobbies mis à jour');

            return $this->redirectToRoute('app_profil');
        }

        return $this->render('profil/_edit_hobbies.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/profil/edit', name: 'app_profil_edit', methods: ['POST'])]
    public function edit(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        $user->setLogin($request->request->get('login'));

        if ($user instanceof Etudiant) {
            $user->setNomEtud($request->request->get('nomEtud'));
            $user->setPnomEtud($request->request->get('pnomEtud'));
            $user->setSexe($request->request->get('sexe'));
            $user->setFormation($request->request->get('formation'));
            $user->setDescEtud($request->request->get('descEtud'));
        } elseif ($user instanceof Famille) {
            $user->setNomFamille($request->request->get('nomFamille'));
        }

        $avatarFile = $request->files->get('avatar');
        if ($avatarFile) {
            $filename = uniqid().'.'.$avatarFile->guessExtension();
            $avatarFile->move($this->getParameter('avatars_directory'), $filename);
            $user->setAvatar($filename);
        }

        $em->persist($user);
        $em->flush();

        $this->addFlash('success', 'Profil mis à jour avec succès !');

        return $this->redirectToRoute('app_profil');
    }
}
