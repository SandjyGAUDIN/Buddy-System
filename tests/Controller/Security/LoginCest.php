<?php

namespace App\Tests\Controller\Security;

use App\Factory\LocalFactory;
use App\Factory\PaysFactory;
use App\Tests\Support\ControllerTester;

class LoginCest
{
    public function loginPageIsAccessible(ControllerTester $I): void
    {
        $I->amOnPage('/login');
        $I->seeResponseCodeIsSuccessful();

        $I->see('Se connecter', 'button');
        $I->seeElement('input[name="_username"]');
        $I->seeElement('input[name="_password"]');
        $I->seeElement('input[name="_csrf_token"]');
        $I->seeElement('button[type="submit"]');
        $I->seeLink('Créer un compte', '/register');
    }

    public function loginPageForLoggedInUser(ControllerTester $I): void
    {
        $user = LocalFactory::createOne([
            'email' => 'test@example.com',
            'pnomEtud' => 'test',
            'nomEtud' => 'test',
            'login' => 'test',
            'password' => password_hash('test', CRYPT_SHA256),
            'roles' => ['ROLE_USER'],
            'sexe' => 'H',
            'formation' => 'BUT',
            'avatar' => 'default.png',
            'pays' => PaysFactory::findOrCreate(['nomPays' => 'France']),
        ]);

        $I->amLoggedInAs($user);
        $I->amOnPage('/login');

        $I->see('Vous êtes connecté en tant que test');
        $I->seeLink('Consulter mon profil', '/profil');
        $I->seeLink('Déconnexion', '/logout');
    }
}
