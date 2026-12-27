<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Entity\Local;
use App\Entity\Utilisateur;
use App\Factory\EvenementFactory;
use App\Factory\FamilleFactory;
use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Tests\Support\ControllerTester;
use Faker\Factory;
use Faker\Generator;

final class IndexCest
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

    public function eventListContainsRightNumberOfEvents(ControllerTester $I): void
    {
        $user = $this->createUser($I);

        $famille = FamilleFactory::createOne();
        EvenementFactory::new([
            'famille' => $famille,
        ])->createMany(3);

        $I->amLoggedInAs($user);

        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Événements');

        $I->seeNumberOfElements('.card.shadow.border-0', 3);
    }

    public function emptyEventListDisplaysInfoMessage(ControllerTester $I): void
    {
        $me = $this->createUser($I);
        $I->amLoggedInAs($me);

        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();

        $I->see('Aucun événement planifié pour le moment.', '.alert-info');
    }

    public function familyUserSeesCreateEventButton(ControllerTester $I): void
    {
        $famille = FamilleFactory::createOne();

        $I->amLoggedInAs($famille);
        $I->amOnPage('/event');

        $I->see('Planifier un événement');
        $I->seeLink('Planifier un événement', '/event/new');
    }

    public function internationalDoesNotSeeCreateEventButton(ControllerTester $I): void
    {
        $user = InternationalFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/event');

        $I->dontSee('Planifier un événement');
    }

    public function localDoesNotSeeCreateEventButton(ControllerTester $I): void
    {
        $user = LocalFactory::createOne();

        $I->amLoggedInAs($user);
        $I->amOnPage('/event');

        $I->dontSee('Planifier un événement');
    }

    public function eventEditButtonVisibleOnlyForOwner(ControllerTester $I): void
    {
        $owner = FamilleFactory::createOne();
        $other = FamilleFactory::createOne();

        $event = EvenementFactory::createOne([
            'famille' => $owner,
            'descEv' => 'Anniversaire',
        ]);

        $I->amLoggedInAs($owner);
        $I->amOnPage('/event');

        $I->see('Modifier l’événement');
        $I->seeLink('Modifier l’événement', '/event/'.$event->getId().'/edit');

        $I->amLoggedInAs($other);
        $I->amOnPage('/event');

        $I->dontSee('Modifier l’événement');
        $I->dontSee('Supprimer l’événement');
    }
}
