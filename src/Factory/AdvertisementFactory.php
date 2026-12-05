<?php

namespace App\Factory;

use App\Entity\Advertisement;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Advertisement>
 */
final class AdvertisementFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return Advertisement::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return static fn (): array => [
            'category' => CategoryFactory::randomOrCreate(),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-2 months', 'now')
            ),
            'description' => self::faker()->text(500),
            'location' => self::faker()->city(),
            'owner' => UserFactory::randomOrCreate(),
            'price' => self::faker()->numberBetween(0, 1500),
            'title' => self::faker()->text(100),
            'updatedAt' => null,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Advertisement $advertisement): void {})
        ;
    }
}
