<?php

namespace App\Tests\Controller\Security;

use App\Tests\Support\ControllerTester;

class RegistrationCest
{
    public function registrationPageIsAccessible(ControllerTester $I): void
    {
        $I->amOnPage('/register');
        $I->seeResponseCodeIsSuccessful();

        $I->see('Type d’utilisateur', 'label');
        $I->see('Identifiant', 'label');
        $I->see('Adresse email', 'label');
        $I->see('Mot de passe', 'label');
        $I->see("S'inscrire", 'button');
    }

    public function registrationFormFieldsAreVisible(ControllerTester $I): void
    {
        $I->amOnPage('/register');

        // Champs généraux
        $I->seeElement('input[name="registration[login]"]');
        $I->seeElement('input[name="registration[email]"]');
        $I->seeElement('input[name="registration[plainPassword]"]');

        // Type utilisateur (radio)
        $I->seeElement('input[data-registration-target="typeUtilisateur"]');

        // Type étudiant (radio)
        $I->seeElement('input[name="registration[typeEtudiant]"]');

        // Famille
        $I->seeElement('input[name="registration[nomFamille]"]');

        // Étudiant
        $I->seeElement('input[name="registration[nomEtud]"]');
        $I->seeElement('input[name="registration[pnomEtud]"]');
        $I->seeElement('select[name="registration[sexe]"]');
        $I->seeElement('input[name="registration[dateNais]"]');
        $I->seeElement('input[name="registration[formation]"]');
        $I->seeElement('select[name="registration[pays]"]');
    }

    public function submittingEmptyFormShowsErrors(ControllerTester $I): void
    {
        $I->amOnPage('/register');

        $I->submitForm('button[type="submit"]', []);

        $I->see('Le login ne peut pas être vide');
        $I->see('Veuillez choisir un type d’utilisateur');
    }

    public function formCanBeSubmittedWithValidData(ControllerTester $I): void
    {
        $I->amOnPage('/register');

        $I->submitForm('button[type="submit"]', [
            'registration[login]' => 'testuser',
            'registration[email]' => 'test@example.com',
            'registration[plainPassword]' => 'password123',
            'registration[typeUtilisateur]' => 'etudiant',
            'registration[typeEtudiant]' => 'international',
            'registration[nomEtud]' => 'Dupont',
            'registration[pnomEtud]' => 'Jean',
            'registration[sexe]' => 'M',
            'registration[dateNais]' => '2000-01-01',
            'registration[formation]' => 'L1',
            'registration[pays]' => 'FR',
            'registration[nomFamille]' => 'FamilleDupont',
        ]);

        $I->seeInCurrentUrl('/');
        $I->see('Inscription', 'h1');
    }
}
