<?php

declare(strict_types=1);

namespace App\Tests\Controller\Inbox;

use App\Entity\Conversation;
use App\Entity\International;
use App\Entity\Utilisateur;
use App\Tests\Support\ControllerTester;
use Faker\Factory;
use Faker\Generator;

final class InboxCest
{
    private Generator $faker;

    private function createUser(ControllerTester $I): Utilisateur
    {
        $user = new International();
        $user->setLogin($this->faker->userName());
        $user->setEmail($this->faker->email());
        $user->setDateCreation($this->faker->dateTimeThisYear());
        $user->setPassword('password');

        $I->haveInRepository($user);

        return $user;
    }

    private function createConversation(ControllerTester $I, Utilisateur $u1, Utilisateur $u2, bool $pinned = false): Conversation
    {
        $conversation = new Conversation();
        $conversation->addParticipant($u1);
        $conversation->addParticipant($u2);
        $conversation->setPinned($pinned);

        $I->haveInRepository($conversation);

        return $conversation;
    }

    public function _before(ControllerTester $I): void
    {
        $this->faker = Factory::create('fr_FR');
    }

    public function testAccessDeniedForAnonymous(ControllerTester $I): void
    {
        $I->amOnPage('/inbox');
        $I->seeCurrentRouteIs('app_login');
    }

    public function testInboxDisplaysConversations(ControllerTester $I): void
    {
        $me = $this->createUser($I);
        $other = $this->createUser($I);

        $I->amLoggedInAs($me);

        $this->createConversation($I, $me, $other);

        $I->amOnPage('/inbox');
        $I->seeResponseCodeIs(200);
        $I->see('💬 Mes conversations');
    }

    public function testTogglePinConversation(ControllerTester $I): void
    {
        $me = $this->createUser($I);
        $other = $this->createUser($I);

        $I->amLoggedInAs($me);

        $conversation = $this->createConversation($I, $me, $other, false);
        $convId = $conversation->getId();

        $I->sendPost("/conversation/$convId/toggle-pin");

        $I->seeCurrentRouteIs('app_inbox');

        $I->seeInRepository(Conversation::class, [
            'id' => $convId,
            'pinned' => true,
        ]);
    }

    public function testStartConversationRedirectsToChat(ControllerTester $I): void
    {
        $me = $this->createUser($I);
        $other = $this->createUser($I);

        $I->amLoggedInAs($me);

        $otherId = $other->getId();
        $I->amOnPage("/conversation/start/$otherId");

        $I->seeCurrentRouteIs('app_chat');
        $I->seeInRepository(Conversation::class);
    }
}
