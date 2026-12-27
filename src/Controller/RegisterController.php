<?php

namespace App\Controller;

use App\Entity\Famille;
use App\Entity\International;
use App\Entity\Local;
use App\Form\Model\RegistrationData;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $data = new RegistrationData();

        $form = $this->createForm(RegistrationType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $existingUser = $em->getRepository(Famille::class)->findOneBy(['email' => $data->email]);
            if (!$existingUser) {
                $existingUser = $em->getRepository(Local::class)->findOneBy(['email' => $data->email]);
            }
            if (!$existingUser) {
                $existingUser = $em->getRepository(International::class)->findOneBy(['email' => $data->email]);
            }

            if ($existingUser) {
                $this->addFlash('danger', 'Un compte avec cette adresse email existe déjà.');

                return $this->redirectToRoute('app_register');
            }

            if ('famille' === $data->typeUtilisateur) {
                $user = new Famille();
            } else {
                if (!$data->typeEtudiant) {
                    $this->addFlash('danger', 'Un étudiant doit être local ou international.');

                    return $this->redirectToRoute('app_register');
                }
                $user = 'local' === $data->typeEtudiant ? new Local() : new International();
            }

            $user->fillFromDTO($data);
            $user->setPassword($hasher->hashPassword($user, $data->plainPassword));
            $user->setDateCreation(new \DateTime());
            $user->setCguAcceptedAt(new \DateTimeImmutable());

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
