<?php

declare(strict_types=1);

namespace App\Tests\Controller\Country;

use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Factory\PaysFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function countryListContainsRightNumberOfCountries(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $france = PaysFactory::createOne();
        $spain = PaysFactory::createOne();

        InternationalFactory::createMany(2, ['pays' => $france]);
        InternationalFactory::createMany(1, ['pays' => $spain]);

        $I->amOnPage('/country');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Pays d\'origine des étudiants');

        $I->seeNumberOfElements('.card', 3);
    }

    public function emptyCountryListDisplaysInfoMessage(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/country');
        $I->seeResponseCodeIsSuccessful();

        $I->see('Aucun pays trouvé');
    }

    public function countryCardContainsStudentCountAndLink(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $country = PaysFactory::createOne([
            'nomPays' => 'Italie',
        ]);

        InternationalFactory::createMany(3, ['pays' => $country]);

        $I->amOnPage('/country');

        $I->see('Italie');
        $I->see('3 étudiants');
        $I->seeLink('Voir →', '/country/'.$country->getId());
    }
}
