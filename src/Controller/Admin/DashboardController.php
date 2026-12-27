<?php

namespace App\Controller\Admin;

use App\Entity\Conversation;
use App\Entity\Evenement;
use App\Entity\Famille;
use App\Entity\Hobby;
use App\Entity\International;
use App\Entity\Langue;
use App\Entity\LangueParlee;
use App\Entity\Local;
use App\Entity\Message;
use App\Entity\Pays;
use App\Entity\Sejour;
use App\Entity\Sortie;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    private EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function index(): Response
    {
        return $this->render('admin/index.html.twig', [
            'internationalCount' => $this->em->getRepository(International::class)->count([]),
            'localCount' => $this->em->getRepository(Local::class)->count([]),
            'messageCount' => $this->em->getRepository(Message::class)->count([]),
            'evenementCount' => $this->em->getRepository(Evenement::class)->count([]),
            'sortieCount' => $this->em->getRepository(Sortie::class)->count([]),
            'sejourCount' => $this->em->getRepository(Sejour::class)->count([]),
            'familleCount' => $this->em->getRepository(Famille::class)->count([]),
            'hobbyCount' => $this->em->getRepository(Hobby::class)->count([]),
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()->setTitle('Panel Admin');
    }

    public function configureAssets(): Assets
    {
        return Assets::new()->addCssFile('assets/styles/admin.css');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToRoute('Accueil', 'fas fa-home', 'app_home');

        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkToCrud('Étudiants internationaux', 'fas fa-globe', International::class);
        yield MenuItem::linkToCrud('Étudiants locaux', 'fas fa-user-graduate', Local::class);
        yield MenuItem::linkToCrud('Familles', 'fas fa-house-user', Famille::class);

        yield MenuItem::section('Communication');
        yield MenuItem::linkToCrud('Conversations', 'fas fa-comments', Conversation::class);
        yield MenuItem::linkToCrud('Messages', 'fas fa-envelope', Message::class);
        yield MenuItem::linkToCrud('Langues parlées', 'fas fa-comment-dots', LangueParlee::class);

        yield MenuItem::section('Organisation');
        yield MenuItem::linkToCrud('Événements', 'fas fa-calendar-alt', Evenement::class);
        yield MenuItem::linkToCrud('Sorties', 'fas fa-map-marked-alt', Sortie::class);
        yield MenuItem::linkToCrud('Séjours', 'fas fa-suitcase-rolling', Sejour::class);

        yield MenuItem::section('Référentiels');
        yield MenuItem::linkToCrud('Pays', 'fas fa-flag', Pays::class);
        yield MenuItem::linkToCrud('Langues', 'fas fa-language', Langue::class);
        yield MenuItem::linkToCrud('Hobbies', 'fas fa-heart', Hobby::class);
    }
}
