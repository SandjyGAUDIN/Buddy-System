<?php

namespace App\Service;

class ChatbotService
{
    private array $faq = [
        [
            'keywords' => ['membre', 'membres', 'trouver'],
            'response' => 'Vous pouvez consulter la liste des membres depuis la page Communauté.',
        ],
        [
            'keywords' => ['buddy', 'devenir'],
            'response' => 'Pour devenir buddy, inscrivez-vous et complétez votre profil.',
        ],
        [
            'keywords' => ['contacter', 'contact', 'équipe'],
            'response' => 'Vous pouvez nous contacter via la page Contact.',
        ],
    ];

    public function reply(string $message): string
    {
        $message = strtolower($message);

        foreach ($this->faq as $item) {
            foreach ($item['keywords'] as $keyword) {
                if (str_contains($message, $keyword)) {
                    return $item['response'];
                }
            }
        }

        return 'Je n’ai pas compris, utilisez les phrases proposées ci-dessus.';
    }
}
