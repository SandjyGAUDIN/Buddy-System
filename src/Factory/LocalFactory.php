<?php

namespace App\Factory;

use App\Entity\Local;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Local>
 */
final class LocalFactory extends PersistentObjectFactory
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
        return Local::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $domainName = self::faker()->domainName();
        $firstName = self::faker()->firstName();
        $lastName = self::faker()->lastName();

        $createdAt = self::faker()->dateTimeBetween('-5 years', 'now');
        $dateOfBirth = self::faker()->dateTimeBetween('-30 years', $createdAt);

        $class = ['BUT', 'L', 'DUT', 'LIC'];
        $grade = ['1', '2', '3'];

        return [
            'avatar' => null,
            'dateCreation' => $createdAt,
            'dateNais' => $dateOfBirth,
            'email' => "{$this->normalizeName($firstName.$lastName)}@$domainName",
            'formation' => $class[array_rand($class)].$grade[array_rand($grade)],
            'login' => self::faker()->word(),
            'nomEtud' => $lastName,
            'password' => self::faker()->sha256(),
            'pnomEtud' => $firstName,
            'sexe' => self::faker()->randomElement(['H', 'F']),
            'pays' => PaysFactory::findOrCreate(['nomPays' => 'France']),
            'etudSuperviseur' => null,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Local $local): void {})
        ;
    }
}
