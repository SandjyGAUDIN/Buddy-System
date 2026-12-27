<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Local;
use App\Entity\Sortie;
use App\Entity\Utilisateur;
use App\Tests\Support\ControllerTester;
use Faker\Factory;
use Faker\Generator;

final class SortieCest
{
    private Generator $faker;

    private function createUser(ControllerTester $I): Utilisateur
    {
        $user = new Local();
        $user->setLogin($this->faker->userName());
        $user->setEmail($this->faker->email());
        $user->setDateCreation($this->faker->dateTimeThisYear());
        $user->setPassword('password');

        $I->haveInRepository($user);

        return $user;
    }

    public function _before(ControllerTester $I): void
    {
        $this->faker = Factory::create('fr_FR');
    }

    public function indexPageWorks(ControllerTester $I): void
    {
        $me = $this->createUser($I);
        $I->amLoggedInAs($me);
        $I->amOnPage('/sortie');
        $I->seeResponseCodeIs(200);
        $I->see('Sorties Étudiantes', 'h1'); // Adapte selon ton titre dans le twig
    }

    public function createSortieSuccessfully(ControllerTester $I): void
    {
        $etudiant = $this->createUser($I);
        $I->amLoggedInAs($etudiant);

        $I->amOnPage('/sortie/new');
        $I->seeResponseCodeIs(200);

        $I->submitForm('form[name="sortie"]', [
            'sortie[descSortie]' => 'On va voir le dernier film Marvel.',
            'sortie[dateSortie]' => '2026-05-20 14:00:00',
            'sortie[cpSortie]' => '51100',
            'sortie[villeSortie]' => 'Reims',
            'sortie[adrSortie]' => '12 rue des brebies',
        ]);

        $I->seeInCurrentUrl('/sortie');
        $I->see('Votre sortie a bien été publiée !', '.alert-success');
        $I->seeInRepository(Sortie::class, ['descSortie' => 'On va voir le dernier film Marvel.']);
    }

    public function cannotEditOtherStudentSortie(ControllerTester $I): void
    {
        $owner = $this->createUser($I);
        $hacker = $this->createUser($I);

        $sortieId = $I->haveInRepository(Sortie::class, [
            'etudiant' => $owner,
            'descSortie' => 'On va voir le dernier film Marvel.',
            'dateSortie' => new \DateTime('2026-05-20 14:00:00'),
            'cpSortie' => '51100',
            'villeSortie' => 'Reims',
            'adrSortie' => '12 rue des brebies',
        ]);

        $I->amLoggedInAs($hacker);
        $I->amOnPage("/sortie/$sortieId/edit");

        $I->seeInCurrentUrl('/sortie');
        $I->see("Vous ne pouvez pas modifier la sortie d'un autre étudiant.", '.alert-danger');
    }

    public function deleteSortieProtection(ControllerTester $I): void
    {
        $owner = $this->createUser($I);
        $hacker = $this->createUser($I);

        $sortieId = $I->haveInRepository(Sortie::class, [
            'etudiant' => $owner,
            'descSortie' => 'On va voir le dernier film Marvel.',
            'dateSortie' => new \DateTime('2026-05-20 14:00:00'),
            'cpSortie' => '51100',
            'villeSortie' => 'Reims',
            'adrSortie' => '12 rue des brebies',
        ]);

        $I->amLoggedInAs($hacker);

        $I->sendPost("/sortie/$sortieId", ['_token' => 'invalid_or_missing']);

        $I->seeInRepository(Sortie::class, ['id' => $sortieId]);
    }
}
