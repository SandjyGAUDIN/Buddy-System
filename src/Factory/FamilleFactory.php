<?php

namespace App\Factory;

use App\Entity\Famille;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Famille>
 */
final class FamilleFactory extends PersistentObjectFactory
{
    private \Transliterator $transliterator;

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
        $this->transliterator = \Transliterator::create('Any-Lower; Latin-ASCII');
    }

    protected function normalizeName(string $name): string
    {
        $nameTransliterated = $this->transliterator->transliterate($name);

        return preg_replace('/[^a-zA-Z]/', '-', $nameTransliterated);
    }

    #[\Override]
    public static function class(): string
    {
        return Famille::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $createdAt = self::faker()->dateTimeBetween('-5 years', 'now');

        $domainName = self::faker()->domainName();
        $firstName = self::faker()->firstName();
        $lastName = self::faker()->lastName();

        return [
            'dateCreation' => $createdAt,
            'email' => "{$this->normalizeName($firstName.$lastName)}@$domainName",
            'login' => self::faker()->word(),
            'nomFamille' => $lastName,
            'password' => self::faker()->sha256(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Famille $famille): void {})
        ;
    }
}
