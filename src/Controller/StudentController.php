<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Entity\Famille;
use App\Entity\International;
use App\Entity\Local;
use App\Entity\Utilisateur;
use App\Form\Model\RegistrationData;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_REMEMBERED')]
final class StudentController extends AbstractController
{
    #[Route('/student', name: 'app_student')]
    public function index(EntityManagerInterface $entityManager, #[MapQueryParameter('search')] ?string $searchText = '', #[MapQueryParameter('type')] ?string $type = 'international',
    ): Response {
        // On s'assure que la valeur est une chaîne vide si le paramètre n'est pas présent
        $searchText = $searchText ?? '';
        $studentType = $type ?? 'international';

        if ('local' === $studentType) {
            $students = $entityManager
               ->getRepository(Local::class)
                ->search($searchText);
        } else {
            $students = $entityManager
                ->getRepository(International::class)
                ->search($searchText);
        }

        return $this->render('student/index.html.twig', [
            'students' => $students,
            'searchText' => $searchText,
            'type' => $studentType,
        ]);
    }

    #[Route('/student/{id}', name: 'app_student_id', requirements: ['id' => '\d+'])]
    public function show(Etudiant $student): Response
    {
        return $this->render('student/show.html.twig', [
            'student' => $student,
        ]);
    }

    #[Route('/student/{id}/supervise', name: 'app_student_supervise', requirements: ['id' => '\d+'])]
    public function supervise(International $student, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Local) {
            throw $this->createAccessDeniedException('Seuls les étudiants locaux peuvent superviser.');
        }

        if (null !== $student->getEtudSuperviseur()) {
            $this->addFlash('warning', 'Cet étudiant est déjà supervisé.');

            return $this->redirectToRoute('app_student');
        }

        $student->setEtudSuperviseur($user);
        $em->flush();

        $this->addFlash('success', 'Étudiant supervisé avec succès.');

        return $this->redirectToRoute('app_student_id', [
            'id' => $student->getId(),
        ]);
    }

    #[Route('/student/{id}/unsupervise', name: 'app_student_unsupervise', requirements: ['id' => '\d+'])]
    public function unsupervise(International $student, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user instanceof Local || $student->getEtudSuperviseur() !== $user) {
            throw $this->createAccessDeniedException();
        }

        $student->setEtudSuperviseur(null);
        $em->flush();

        $this->addFlash('success', 'Supervision supprimée.');

        return $this->redirectToRoute('app_student_id', [
            'id' => $student->getId(),
        ]);
    }

    #[Route('/student/create', name: 'app_admin_student_create')]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $data = new RegistrationData();

        $form = $this->createForm(RegistrationType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $existingUser = $em->getRepository(Famille::class)->findOneBy(['email' => $data->email])
                ?? $em->getRepository(Local::class)->findOneBy(['email' => $data->email])
                ?? $em->getRepository(International::class)->findOneBy(['email' => $data->email]);

            if ($existingUser) {
                $this->addFlash('danger', 'Un compte avec cette adresse email existe déjà.');

                return $this->redirectToRoute('app_admin_student_create');
            }

            if ('famille' === $data->typeUtilisateur) {
                $user = new Famille();
            } else {
                if (!$data->typeEtudiant) {
                    $this->addFlash('danger', 'Un étudiant doit être local ou international.');

                    return $this->redirectToRoute('app_admin_student_create');
                }
                $user = 'local' === $data->typeEtudiant ? new Local() : new International();
            }

            if (method_exists($user, 'fillFromDTO')) {
                $user->fillFromDTO($data);
            } else {
                $user->setLogin($data->login);
                $user->setEmail($data->email);
                if ($user instanceof Famille) {
                    $user->setNomFamille($data->nomFamille);
                } else {
                    $user->setNomEtud($data->nomEtud);
                    $user->setPnomEtud($data->pnomEtud);
                    $user->setSexe($data->sexe);
                    $user->setDateNais($data->dateNais);
                    $user->setFormation($data->formation);
                    $user->setPays($data->pays);
                }
            }

            if ($data->plainPassword) {
                $user->setPassword($hasher->hashPassword($user, $data->plainPassword));
            }

            $user->setDateCreation(new \DateTime());

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Nouvel utilisateur créé avec succès !');

            return $this->redirectToRoute('app_student_id', ['id' => $user->getId()]);
        }

        return $this->render('student/create.html.twig', [
            'form' => $form->createView(),
            'submit_label' => 'Ajouter',
            'page_title' => 'Créer un nouvel utilisateur',
        ]);
    }

    #[Route('/student/{id}/update', name: 'app_admin_student_update', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function update(Utilisateur $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $user->setLogin($request->request->get('login'));
            $user->setNomEtud($request->request->get('nomEtud'));
            $user->setPnomEtud($request->request->get('pnomEtud'));
            $user->setSexe($request->request->get('sexe'));
            $user->setFormation($request->request->get('formation'));
            $user->setDescEtud($request->request->get('descEtud'));

            $avatarFile = $request->files->get('avatar');
            if ($avatarFile) {
                $filename = uniqid().'.'.$avatarFile->guessExtension();
                $avatarFile->move($this->getParameter('avatars_directory'), $filename);
                $user->setAvatar($filename);
            }

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Utilisateur mis à jour avec succès !');

            return $this->redirectToRoute('app_student_id', ['id' => $user->getId()]);
        }

        return $this->render('profil/_edit.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/student/{id}/delete', name: 'app_admin_student_delete', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Utilisateur $student, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createFormBuilder()
            ->add('delete', SubmitType::class, ['label' => 'Confirmer'])
            ->add('cancel', SubmitType::class, ['label' => 'Annuler'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->get('delete')->isClicked()) {
                $em->remove($student);
                $em->flush();

                return $this->redirectToRoute('app_student');
            }

            // Redirection après succès
            return $this->redirectToRoute('app_student_id', ['id' => $student->getId()]);
        }

        return $this->render('student/delete.html.twig', [
            'student' => $student,
            'form' => $form->createView(),
        ]);
    }
}
