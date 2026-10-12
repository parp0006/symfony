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
            FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES,
        );

        if (false === $names || [] === $names) {
            return;
        }

        $names = array_map('trim', $names);

        $firstName = array_shift($names);
        $this->addState(
            'category_without_advertisement',
            CategoryFactory::createOne(['name' => $firstName]),
        );

        $this->addToPool(
            'categories',
            CategoryFactory::createSequence(
                array_map(static fn (string $name): array => ['name' => $name], $names),
            ),
        );
    }
}
