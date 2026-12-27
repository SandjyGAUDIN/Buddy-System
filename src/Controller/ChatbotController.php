<?php

namespace App\Controller;

use App\Service\ChatbotService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ChatbotController extends AbstractController
{
    #[Route('/chatbot/message', methods: ['POST'])]
    public function message(Request $request, ChatbotService $chatbot): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $response = $chatbot->reply($data['message'] ?? '');

        return new JsonResponse(['response' => $response]);
    }
}
