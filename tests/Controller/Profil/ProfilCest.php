<?php

namespace App\Tests\Controller\Profil;

use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Tests\Support\ControllerTester;

class ProfilCest
{
    public function profilPageIsAccessible(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/profil');

        $I->seeResponseCodeIsSuccessful();

        $I->see('📋 Informations générales', 'div.card-header');
        $I->see('👤 Profil', 'div.card-header');

        $I->see('✏️ Modifier le profil', 'button');
        $I->see('🚪 Déconnexion', 'a');
    }

    public function profilDisplaysUserData(ControllerTester $I): void
    {
        $user = InternationalFactory::createOne([
            'login' => 'testuser',
            'email' => 'testuser@example.com',
        ]);
        $I->amLoggedInAs($user);

        $I->amOnPage('/profil');

        $I->see('testuser', 'p');
        $I->see('testuser@example.com', 'p');

        $I->seeElement('span.badge');

        $I->see('Étudiant International', 'span.badge');
    }

    public function profilModalsAreVisible(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/profil');

        $I->seeElement('button[data-bs-target="#editProfileModal"]');
        $I->seeElement('button[data-bs-target="#editHobbiesModal"]');
    }
}
