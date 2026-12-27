<?php

namespace App\Tests\Controller\Admin;

use App\Factory\LocalFactory;
use App\Tests\Support\ControllerTester;
use Codeception\Util\HttpCode;

class AdminDashboardCest
{
    public function accessDeniedForAnonymous(ControllerTester $I): void
    {
        $I->amOnPage('/admin');

        $I->seeResponseCodeIs(HttpCode::OK);
        $I->see('Connexion');
        $I->seeElement('form');
    }

    public function accessDeniedForNonAdmin(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/admin');

        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanAccessDashboard(ControllerTester $I): void
    {
        $admin = LocalFactory::createOne([
            'roles' => ['ROLE_ADMIN'],
        ]);

        $I->amLoggedInAs($admin);
        $I->amOnPage('/admin');

        $I->seeResponseCodeIsSuccessful();
        $I->see('Statistiques', 'h1');
    }

    public function adminSeesStatisticsCards(ControllerTester $I): void
    {
        $admin = LocalFactory::createOne([
            'roles' => ['ROLE_ADMIN'],
        ]);

        $I->amLoggedInAs($admin);
        $I->amOnPage('/admin');

        $I->see('Étudiants internationaux');
        $I->see('Étudiants locaux');
        $I->see('Messages');
        $I->see('Événements');
        $I->see('Sorties');
        $I->see('Séjours');
        $I->see('Familles');
        $I->see('Hobbies');
    }
}
