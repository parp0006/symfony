<?php

use TwigCsFixer\Config\Config;

$config = new Config();
$config->getFinder()
    ->in(__DIR__ . '/templates');

$config->setCacheFile(__DIR__ . '/var/.twig-cs-fixer.cache');

return $config;
