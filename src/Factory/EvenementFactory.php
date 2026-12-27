<?php

namespace App\Factory;

use App\Entity\Evenement;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Evenement>
 */
final class EvenementFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Evenement::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'descEv' => self::faker()->sentence(8),
            'adrEv' => self::faker()->streetAddress(),
            'villeEv' => self::faker()->city(),
            'cpEv' => self::faker()->numerify('#####'),
            'dateEv' => self::faker()->dateTimeBetween('+1 day', '+1 year'),
            'famille' => FamilleFactory::new(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Evenement $event): void {})
        ;
    }
}
