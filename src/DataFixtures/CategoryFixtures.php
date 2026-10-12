<?php

namespace App\DataFixtures;

use App\Story\CategoryStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\Persistence\flush_after;

class CategoryFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        flush_after(static function (): void {
            CategoryStory::load();
        });
    }
}
