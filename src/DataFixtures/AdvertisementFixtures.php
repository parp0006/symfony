<?php

namespace App\DataFixtures;

use App\Factory\AdvertisementFactory;
use App\Story\AppStory;
use App\Story\CategoryStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AdvertisementFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        AdvertisementFactory::createMany(500, static fn (): array => [
            'category' => CategoryStory::getRandom('categories'),
            'owner' => AppStory::getRandom('users'),
        ]);

        AdvertisementFactory::createMany(20, static fn (): array => [
            'category' => CategoryStory::getRandom('categories'),
            'owner' => AppStory::get('user'),
        ]);
    }

    public function getDependencies(): array
    {
        return [
            AppFixtures::class,
            CategoryFixtures::class,
        ];
    }
}
