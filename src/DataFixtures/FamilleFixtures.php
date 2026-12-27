<?php

namespace App\DataFixtures;

use App\Factory\FamilleFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class FamilleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        FamilleFactory::createMany(3);

        // $product = new Product();
        // $manager->persist($product);
        // $manager->flush();
    }
}
