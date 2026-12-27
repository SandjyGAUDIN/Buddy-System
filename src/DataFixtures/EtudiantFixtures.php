<?php

namespace App\DataFixtures;

use App\Factory\InternationalFactory;
use App\Factory\LocalFactory;
use App\Factory\PaysFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EtudiantFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        LocalFactory::createOne([
            'email' => 'root@example.com',
            'pnomEtud' => 'Admin',
            'nomEtud' => 'Admin',
            'login' => 'admin',
            'password' => password_hash('admin', CRYPT_SHA256),
            'roles' => ['ROLE_ADMIN'],
            'sexe' => 'H',
            'formation' => 'LIC3',
            'avatar' => 'admin.png',
            'pays' => PaysFactory::findOrCreate(['nomPays' => 'France']),
        ]);

        LocalFactory::createMany(25);
        InternationalFactory::createMany(25);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            FamilleFixtures::class,
            PaysFixtures::class,
        ];
    }
}
