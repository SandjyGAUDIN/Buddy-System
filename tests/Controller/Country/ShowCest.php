<?php

declare(strict_types=1);

namespace App\Tests\Controller\Country;

use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Factory\PaysFactory;
use App\Tests\Support\ControllerTester;

final class ShowCest
{
    public function countryPageDisplaysStudents(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $country = PaysFactory::createOne([
            'nomPays' => 'Canada',
        ]);

        InternationalFactory::createMany(2, ['pays' => $country]);

        $I->amOnPage('/country/'.$country->getId());
        $I->seeResponseCodeIsSuccessful();

        $I->seeInTitle('Canada » étudiants');

        $I->seeNumberOfElements('.col-12.col-md-6.col-lg-4 .card', 2);
    }

    public function emptyStudentListDisplaysWarning(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $country = PaysFactory::createOne();

        $I->amOnPage('/country/'.$country->getId());

        $I->see('Aucun étudiant pour ce pays.');
    }

    public function adminSeesCreateStudentButton(ControllerTester $I): void
    {
        $admin = LocalFactory::createOne([
            'roles' => ['ROLE_ADMIN'],
        ]);

        $country = PaysFactory::createOne();

        $I->amLoggedInAs($admin);
        $I->amOnPage('/country/'.$country->getId());

        $I->see('Ajouter un utilisateur');
        $I->seeLink('Ajouter un utilisateur', '/student/create');
    }

    public function nonAdminDoesNotSeeCreateStudentButton(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $country = PaysFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/country/'.$country->getId());

        $I->dontSee('Ajouter un utilisateur');
    }

    public function studentSearchFiltersResults(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $country = PaysFactory::createOne();

        InternationalFactory::createOne([
            'pays' => $country,
            'pnomEtud' => 'Jean',
        ]);

        InternationalFactory::createOne([
            'pays' => $country,
            'pnomEtud' => 'Maria',
        ]);

        $I->amOnPage('/country/'.$country->getId().'?search=Jean');

        $I->see('Jean');
        $I->dontSee('Maria');
    }
}
