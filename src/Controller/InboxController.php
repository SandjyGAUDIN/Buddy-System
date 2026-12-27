<?php

namespace App\Controller;

use App\Entity\Conversation;
use App\Entity\Utilisateur;
use App\Repository\ConversationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
#[IsGranted('IS_AUTHENTICATED_REMEMBERED')]
final class InboxController extends AbstractController
{
    #[Route('/inbox', name: 'app_inbox')]
    public function index(ConversationRepository $repo): Response
    {
        $user = $this->getUser();

        $conversations = $repo->findForUser($user);

        foreach ($conversations as $conversation) {
            $lastMessage = $repo->getLastMessage($conversation);
            $conversation->setLastMessage($lastMessage);
        }

        return $this->render('inbox/index.html.twig', [
            'conversations' => $conversations,
            'currentUser' => $user,
        ]);
    }

    #[Route('/conversation/{id}/toggle-pin', name: 'conversation_toggle_pin', methods: ['POST'])]
    public function togglePin(Conversation $conversation, EntityManagerInterface $em): Response
    {
        $conversation->setPinned(!$conversation->isPinned());
        $em->flush();

        return $this->redirectToRoute('app_inbox');
    }

    #[Route('/conversation/start/{id}', name: 'app_conversation_start')]
    public function startConversation(Utilisateur $otherUser, ConversationRepository $repo): RedirectResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        if ($otherUser === $user) {
            throw $this->createNotFoundException('Impossible de démarrer une conversation avec soi-même.');
        }

        // Récupère ou crée la conversation
        $conversation = $repo->getOrCreateConversationBetween($user, $otherUser);

        return $this->redirectToRoute('app_chat', [
            'id' => $conversation->getId(),
        ]);
    }
}
