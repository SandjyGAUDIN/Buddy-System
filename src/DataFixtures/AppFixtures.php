<?php

namespace App\DataFixtures;

use App\Factory\FamilleFactory;
use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Factory\PaysFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        PaysFactory::createOne();
        FamilleFactory::createOne();
        LocalFactory::createOne();
        InternationalFactory::createOne();
    }

    public function getDependencies(): array
    {
        return [
            FamilleFixtures::class,
            PaysFixtures::class,
            EtudiantFixtures::class,
        ];
    }
}
