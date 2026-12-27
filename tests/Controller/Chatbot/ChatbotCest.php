<?php

namespace App\Tests\Controller\Chatbot;

use App\Tests\Support\ControllerTester;

class ChatbotCest
{
    public function chatbotIsVisible(ControllerTester $I): void
    {
        $I->amOnPage('/');

        $I->see('💬 Assistant');
        $I->seeElement('[data-controller="chatbot"]');
    }

    public function chatbotIsClosedByDefault(ControllerTester $I): void
    {
        $I->amOnPage('/');

        $I->seeElement('[data-chatbot-target="body"].d-none');
    }

    public function chatbotHtmlIsPresent(ControllerTester $I): void
    {
        $I->amOnPage('/');

        $I->seeElement('[data-controller="chatbot"]');

        $I->see('💬 Assistant');
        $I->seeElement('[data-chatbot-target="body"].d-none');
    }

    public function suggestionsAreVisible(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->click('[data-controller="chatbot"] .card-header');

        $I->see('Où trouver les membres ?');
        $I->see('Comment devenir buddy ?');
        $I->see('Comment contacter l’équipe ?');
    }

    public function chatbotInputAndSendButtonExist(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->click('[data-controller="chatbot"] .card-header');

        $I->seeElement('[data-chatbot-target="input"]');
        $I->seeElement('button.btn-success');
    }
}
