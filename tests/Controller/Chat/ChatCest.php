<?php

declare(strict_types=1);

namespace App\Tests\Controller\Chat;

use App\Entity\Conversation;
use App\Entity\Local;
use App\Entity\International;
use App\Entity\Message;
use App\Entity\Utilisateur;
use App\Tests\Support\ControllerTester;
use Faker\Factory;
use Faker\Generator;

final class ChatCest
{
    private Generator $faker;

    public function _before(ControllerTester $I): void
    {
        $this->faker = Factory::create('fr_FR');
    }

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

    private function createConversation(
        ControllerTester $I,
        Utilisateur ...$users,
    ): Conversation {
        $conversation = new Conversation();

        foreach ($users as $user) {
            $conversation->addParticipant($user);
        }

        $I->haveInRepository($conversation);

        return $conversation;
    }

    private function createMessage(
        ControllerTester $I,
        Conversation $conversation,
        Utilisateur $author,
        bool $isRead = false,
    ): Message {
        $message = new Message();
        $message->setConversation($conversation);
        $message->setAuthor($author);
        $message->setContenu($this->faker->sentence());
        $message->setDateEnvoi(new \DateTimeImmutable());
        $message->setIsRead($isRead);

        $I->haveInRepository($message);

        return $message;
    }

    public function accessChatAsParticipant(ControllerTester $I): void
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($userA);
        $I->amOnRoute('app_chat', ['id' => $conversation->getId()]);
        $I->seeResponseCodeIs(200);
    }

    public function pollForbiddenForNonParticipant(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $intruder = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($intruder);
        $I->sendGet("/chat/{$conversation->getId()}/poll");

        $I->seeResponseCodeIs(403);
    }

    public function lastStatusForbiddenForNonParticipant(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $intruder = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($intruder);
        $I->sendGet("/chat/{$conversation->getId()}/last-status");

        $I->seeResponseCodeIs(403);
    }

    public function accessChatForbidden(ControllerTester $I): void
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $intruder = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($intruder);
        $I->amOnRoute('app_chat', ['id' => $conversation->getId()]);
        $I->seeResponseCodeIs(403);
    }

    public function sendMessage(ControllerTester $I)
    {
        $sender = $this->createUser($I);
        $receiver = $this->createUser($I);
        $conversation = $this->createConversation($I, $sender, $receiver);

        $I->amLoggedInAs($sender);

        $I->amOnRoute('app_chat', ['id' => $conversation->getId()]);

        $I->submitForm('form[name="message"]', [
            'message[contenu]' => 'Hello world',
        ]);

        $I->seeResponseCodeIs(200);

        $I->seeInRepository(Message::class, [
            'conversation' => $conversation,
            'author' => $sender,
            'contenu' => 'Hello world',
        ]);
    }

    public function pollMarksMessagesAsRead(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $message = $this->createMessage($I, $conversation, $userA, false);

        $I->amLoggedInAs($userB);

        $I->sendGet("/chat/{$conversation->getId()}/poll", [
            'lastId' => 0,
        ]);

        $I->seeResponseCodeIs(200);

        $I->seeInRepository(Message::class, [
            'id' => $message->getId(),
            'isRead' => true,
        ]);
    }

    public function lastMessageStatus(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $message = $this->createMessage($I, $conversation, $userA, true);

        $I->amLoggedInAs($userA);
        $I->sendGet("/chat/{$conversation->getId()}/last-status");

        $I->seeResponseCodeIs(200);
        $I->seeResponseContainsJson([
            'id' => $message->getId(),
            'isRead' => true,
        ]);
    }

    public function pollWithNoMessagesReturnsEmpty(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($userA);
        $I->sendGet("/chat/{$conversation->getId()}/poll");

        $I->seeResponseCodeIs(200);
        $I->seeResponseEquals('');
    }

    public function pollDoesNotMarkOwnMessagesAsRead(ControllerTester $I)
    {
        $user = $this->createUser($I);
        $other = $this->createUser($I);

        $conversation = $this->createConversation($I, $user, $other);

        $message = $this->createMessage($I, $conversation, $user, false);

        $I->amLoggedInAs($user);
        $I->sendGet("/chat/{$conversation->getId()}/poll");

        $I->seeInRepository(Message::class, [
            'id' => $message->getId(),
            'isRead' => false,
        ]);
    }

    public function sendEmptyMessageFails(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($userA);

        $I->sendPost("/chat/{$conversation->getId()}/send", [
            'message' => ['content' => ''],
        ]);

        $I->seeResponseCodeIs(400);
    }

    public function lastStatusOnEmptyConversationReturnsEmptyJson(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($userA);
        $I->sendGet("/chat/{$conversation->getId()}/last-status");

        $I->seeResponseCodeIs(200);
        $I->seeResponseEquals('[]');
    }

    public function lastStatusNotAuthorReturnsEmptyJson(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);

        $conversation = $this->createConversation($I, $userA, $userB);

        $this->createMessage($I, $conversation, $userB, true);

        $I->amLoggedInAs($userA);
        $I->sendGet("/chat/{$conversation->getId()}/last-status");

        $I->seeResponseCodeIs(200);
        $I->seeResponseEquals('[]');
    }

    public function intruderCannotMarkMessagesAsRead(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $intruder = $this->createUser($I);
        $conversation = $this->createConversation($I, $userA, $userB);

        $message = $this->createMessage($I, $conversation, $userA, false);

        $I->amLoggedInAs($intruder);
        $I->sendGet("/chat/{$conversation->getId()}/poll");

        $I->seeResponseCodeIs(403);

        $I->seeInRepository(Message::class, [
            'id' => $message->getId(),
            'isRead' => false,
        ]);
    }

    public function sendMessageWithTooLongContent(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $conversation = $this->createConversation($I, $userA, $userB);

        $I->amLoggedInAs($userA);

        $longMessage = str_repeat('a', 5001);

        $I->sendPost("/chat/{$conversation->getId()}/send", [
            'message' => ['contenu' => $longMessage],
        ]);

        $I->seeResponseCodeIs(400);
    }

    public function pollSetsReadAtTimestamp(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $conversation = $this->createConversation($I, $userA, $userB);
        $message = $this->createMessage($I, $conversation, $userA, false);

        $I->amLoggedInAs($userB);
        $I->sendGet("/chat/{$conversation->getId()}/poll", ['lastId' => 0]);

        $msgEntity = $I->grabEntityFromRepository(Message::class, ['id' => $message->getId()]);
        $I->assertNotNull($msgEntity->getReadAt(), 'La date de lecture doit être renseignée');
    }

    public function lastMessageStatusContainsReadAt(ControllerTester $I)
    {
        $userA = $this->createUser($I);
        $userB = $this->createUser($I);
        $conversation = $this->createConversation($I, $userA, $userB);

        $message = $this->createMessage($I, $conversation, $userA, true);
        $message->setReadAt(new \DateTimeImmutable('2024-01-01 14:30:00'));
        $I->haveInRepository($message);

        $I->amLoggedInAs($userA);
        $I->sendGet("/chat/{$conversation->getId()}/last-status");

        $I->seeResponseContainsJson(['readAt' => '14:30']);
    }
}
