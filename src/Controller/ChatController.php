<?php

namespace App\Controller;

use App\Entity\Conversation;
use App\Entity\Message;
use App\Form\MessageType;
use App\Repository\MessageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_REMEMBERED')]
class ChatController extends AbstractController
{
    #[Route('/chat/{id}', name: 'app_chat', requirements: ['id' => '\d+'])]
    public function chat(
        Conversation $conversation,
        MessageRepository $messageRepository,
    ): Response {
        $user = $this->getUser();

        if (!$conversation->getParticipants()->contains($user)) {
            throw $this->createAccessDeniedException('Vous ne participez pas à cette conversation.');
        }

        $participants = $conversation->getParticipants();
        $recipient = $participants->filter(fn ($p) => $p !== $user)->first();

        $form = $this->createForm(MessageType::class, null, [
            'user_login' => $recipient ? $recipient->getLogin() : '',
        ]);

        $messages = $messageRepository->findBy(
            ['conversation' => $conversation],
            ['dateEnvoi' => 'ASC']
        );

        $lastConversationMessage = !empty($messages) ? end($messages) : null;

        return $this->render('chat/show.html.twig', [
            'conversation' => $conversation,
            'messages' => $messages,
            'form' => $form->createView(),
            'recipient' => $recipient,
            'lastConversationMessageId' => $lastConversationMessage?->getId(),
        ]);
    }

    #[Route('/chat/{id}/send', name: 'app_chat_send', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function send(
        Conversation $conversation,
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();

        if (!$conversation->getParticipants()->contains($user)) {
            throw $this->createAccessDeniedException('Vous ne participez pas à cette conversation.');
        }

        $participants = $conversation->getParticipants();
        $recipient = $participants->filter(fn ($p) => $p !== $user)->first();

        $message = new Message();
        $form = $this->createForm(MessageType::class, $message, [
            'user_login' => $recipient ? $recipient->getLogin() : '',
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $message->setAuthor($user);
            $message->setConversation($conversation);
            $message->setDateEnvoi(new \DateTimeImmutable());
            $conversation->setLastMessageAt(new \DateTimeImmutable());

            $em->persist($message);
            $em->persist($conversation);
            $em->flush();

            return new Response(
                $this->renderView('chat/_message.html.twig', [
                    'message' => $message,
                    'isMine' => true,
                    'isLastConversationMessage' => true,
                ])
            );
        }

        return new Response('', 400);
    }

    #[Route('/chat/{id}/poll', name: 'chat_poll')]
    public function poll(
        Conversation $conversation,
        Request $request,
        MessageRepository $repo,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();

        if (!$conversation->getParticipants()->contains($user)) {
            throw $this->createAccessDeniedException('Vous ne participez pas à cette conversation.');
        }

        $lastId = (int) $request->query->get('lastId', 0);

        $messages = $repo->findNewMessages($conversation, $lastId);

        // Marquer les messages lus côté destinataire
        foreach ($messages as $message) {
            if ($message->getAuthor()->getId() !== $user->getId() && !$message->getIsRead()) {
                $message->setIsRead(true);
                $message->setReadAt(new \DateTimeImmutable());
                $em->persist($message);
            }
        }
        $em->flush();

        // Dernier message de la conversation
        $lastMessage = $repo->findOneBy(
            ['conversation' => $conversation],
            ['dateEnvoi' => 'DESC']
        );

        return $this->render('chat/_messages_partial.html.twig', [
            'messages' => $messages,
            'currentUser' => $user,
            'lastMessage' => $lastMessage,
        ]);
    }

    #[Route('/chat/{id}/last-status', name: 'app_chat_last_status')]
    public function lastStatus(
        Conversation $conversation,
        MessageRepository $repo,
    ): Response {
        $user = $this->getUser();

        if (!$conversation->getParticipants()->contains($user)) {
            throw $this->createAccessDeniedException('Vous ne participez pas à cette conversation.');
        }

        $lastMessage = $repo->findOneBy(
            ['conversation' => $conversation],
            ['dateEnvoi' => 'DESC']
        );

        if (!$lastMessage || $lastMessage->getAuthor() !== $user) {
            return $this->json([]);
        }

        return $this->json([
            'id' => $lastMessage->getId(),
            'isRead' => $lastMessage->getIsRead(),
            'readAt' => $lastMessage->getReadAt()?->format('H:i'),
        ]);
    }

    public function conversation(Conversation $conversation): Response
    {
        $messages = $conversation->getMessages();

        $lastMessageSenderId = null;
        foreach ($messages as $msg) {
            if ($msg->getSender()) {
                $lastMessageSenderId = $msg->getSender()->getId();
            }
        }

        $messagesWithLastFlag = [];
        $lastMessage = $messages->last();

        foreach ($messages as $msg) {
            $messagesWithLastFlag[] = [
                'message' => $msg,
                'is_last_message_conversation' => $msg === $lastMessage && $msg->getSender()->getId() === $lastMessageSenderId,
            ];
        }

        return $this->render('chat/conversation.html.twig', [
            'conversation' => $conversation,
            'messages' => $messagesWithLastFlag,
        ]);
    }
}
