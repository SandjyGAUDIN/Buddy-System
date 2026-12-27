<?php

namespace App\Factory;

use App\Entity\Sortie;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Sortie>
 */
final class SortieFactory extends PersistentObjectFactory
{
    public static function class(): string
    {
        return Sortie::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'adrSortie' => self::faker()->streetAddress(),
            'cpSortie' => self::faker()->postcode(),
            'dateSortie' => self::faker()->dateTimeBetween('now', '+2 months'),
            'descSortie' => self::faker()->paragraph(),
            'villeSortie' => self::faker()->city(),
            // On prend un étudiant au hasard (Local ou International)
            'etudiant' => self::faker()->boolean() ? LocalFactory::random() : InternationalFactory::random(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
