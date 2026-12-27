<?php

declare(strict_types=1);

namespace App\Tests\Controller\Student;

use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Tests\Support\ControllerTester;

class IndexCest
{
    public function studentListContainsRightNumberOfInternationalStudents(ControllerTester $I): void
    {
        InternationalFactory::createMany(5);

        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/student?type=international');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Les étudiants');

        $I->seeNumberOfElements('.card', 6);
    }

    public function studentListContainsRightNumberOfLocalStudents(ControllerTester $I): void
    {
        $localStudents = LocalFactory::createMany(5);

        $user = $localStudents[array_rand($localStudents)];
        $I->amLoggedInAs($user);

        $I->amOnPage('/student?type=local');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Les étudiants');

        $I->seeNumberOfElements('.card', 6);
    }

    public function studentClickOnFirstLinkAndGoodRoute(ControllerTester $I): void
    {
        $user = InternationalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/student');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Les étudiants');

        $links = $I->grabMultiple('.card a.text-decoration-none');
        $I->click($links[0]);
        $I->seeResponseCodeIsSuccessful();

        $I->seeCurrentRouteIs('app_student_id', ['id' => $user->getId()]);
    }

    public function localStudentSuperviseInternationalStudent(ControllerTester $I): void
    {
        $internationalStudent = InternationalFactory::createOne();

        $user = LocalFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/student?type=international');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Les étudiants');

        $I->seeElement('.btn-outline-success');
        $I->click('.btn-outline-success');

        $I->seeCurrentRouteIs('app_student_id', ['id' => $internationalStudent->getId()]);

        $I->see('Étudiant supervisé avec succès.', '.alert-success');
    }
}
