<?php

namespace App\Story;

use App\Factory\CategoryFactory;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Zenstruck\Foundry\Story;

class CategoryStory extends Story
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
    }

    public function build(): void
    {
        $names = file(
            $this->projectDir.'/data/category.txt',
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
        );

        if (empty($names)) {
            return;
        }

        $name = array_map('trim', $names);
        $firstNames = array_shift($name);
        $this->addState(
            'category_without_advertisement',
            CategoryFactory::createOne(['name' => $firstNames]),
        );

        $this->addToPool(
            'categories',
            CategoryFactory::createSequence(
                array_map(static fn (string $name): array => ['name' => $name], $name)
            )
        );
    }
}
