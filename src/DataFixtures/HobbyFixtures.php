<?php

namespace App\DataFixtures;

use App\Factory\HobbyFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class HobbyFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        HobbyFactory::createMany(20);

        // $product = new Product();
        // $manager->persist($product);
        // $manager->flush();
    }
}
