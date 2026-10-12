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
        $path = $this->projectDir.'/data/category.txt';
        $names = is_file($path)
            ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
            : false;

        if (!$names) {
            throw new \RuntimeException(sprintf('Aucune catégorie lisible dans "%s".', $path));
        }

        $this->addToPool(
            'categories',
            CategoryFactory::createSequence(
                array_map(static fn (string $name): array => ['name' => trim($name)], $names)
            ),
        );
    }
}
