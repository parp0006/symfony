<?php

use TwigCsFixer\Config\Config;
use TwigCsFixer\File\Finder;

$finder = new Finder();
$finder->in(__DIR__.'/templates');

$config = new Config();
$config->setFinder($finder);
$config->setCacheFile(__DIR__.'/var/.twig-cs-fixer.cache');

return $config;
