<?php

namespace App\Factory;

use App\Entity\Hobby;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Hobby>
 */
final class HobbyFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
    }

    protected static function generateHobbies(): array
    {
        return [
            'Lecture',
            'Cinéma',
            'Randonnée',
            'Course à pied',
            'Natation',
            'Photographie',
            'Voyage',
            'Cuisine',
            'Jeux vidéo',
            'Musique',
            'Guitare',
            'Piano',
            'Peinture',
            'Dessin',
            'Yoga',
            'Méditation',
            'Jardinage',
            'Écriture',
            'Escalade',
            'Cyclisme',
        ];
    }

    #[\Override]
    public static function class(): string
    {
        return Hobby::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $hobbies = self::generateHobbies();

        return [
            'nomHobby' => self::faker()->unique()->randomElement($hobbies),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Hobby $hobby): void {})
        ;
    }
}
