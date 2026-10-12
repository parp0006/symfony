<?php

namespace App\Story;

use App\Factory\CategoryFactory;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Zenstruck\Foundry\Story;

class CategoryStory extends Story
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private string $projectDir,
    ) {
    }

    public function build(): void
    {
        $filePath = $this->projectDir.'/data/category.txt';

        if (!file_exists($filePath)) {
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (empty($lines)) {
            return;
        }

        $firstName = array_shift($lines);
        $firstCategory = CategoryFactory::createOne(['name' => $firstName]);
        $this->addState('category_without_advertisement', $firstCategory);

        $this->addState('categories', static function () use ($lines) {
            return CategoryFactory::createSequence(
                array_map(fn ($name) => ['name' => $name], $lines)
            );
        });
    }
}
