<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LegalController extends AbstractController
{
    #[Route('/cgu', name: 'app_cgu')]
    public function cgu(): Response
    {
        return $this->render('legal/cgu.html.twig', [
            'cgu_updated_at' => new \DateTimeImmutable('2026-01-17'),
        ]);
    }

    #[Route('/mentionlegal', name: 'app_mentionlegal')]
    public function mentionlegal(): Response
    {
        return $this->render('legal/mentionlegal.html.twig', [
            'mentionlegal_updated_at' => new \DateTimeImmutable('2026-01-17'),
        ]);
    }

    #[Route('privacy', name: 'app_privacy')]
    public function confidentialite(): Response
    {
        return $this->render('legal/confidentialite.html.twig', [
            'confidentialite_updated_at' => new \DateTimeImmutable('2026-01-17'),
        ]);
    }
}
