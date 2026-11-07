<?php

declare(strict_types=1);

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
use App\Tests\Support\ApplicationTester;

final class SearchCest
{
    public function _before(ApplicationTester $I): void
    {
        AdvertisementFactory::truncate();
        CategoryFactory::truncate();

        AdvertisementFactory::createOne([
            'title' => 'GUITARE électrique Fender',
            'description' => 'Instrument en très bon état, peu servi.',
        ]);
        AdvertisementFactory::createOne([
            'title' => 'Ampli pour instrument',
            'description' => 'Idéal pour accompagner une Guitare ou une basse.',
        ]);
        AdvertisementFactory::createOne([
            'title' => 'Table en bois massif',
            'description' => 'Grande table de salle à manger, six places.',
        ]);
    }

    public function searchFormIsInNavbar(ApplicationTester $I): void
    {
        $I->amOnRoute('app_advertisement');

        $I->seeElement('nav form[role="search"] input[name="search"]');
    }

    public function emptySearchDisplaysAllAdvertisements(ApplicationTester $I): void
    {
        $I->amOnRoute('app_advertisement', ['search' => '']);

        $I->seeInTitle('Liste des annonces');
        $I->see('Liste des annonces', 'h1');
        $I->seeNumberOfElements('.advertisement-item', 3);
    }

    public function searchIsCaseInsensitiveOnTitleAndDescription(ApplicationTester $I): void
    {
        $I->amOnPage('/');
        $I->submitForm('nav form[role="search"]', ['search' => 'guitare']);

        $I->seeCurrentRouteIs('app_advertisement');
        $I->seeNumberOfElements('.advertisement-item', 2);
        $I->see('GUITARE électrique Fender', '.advertisement-item');
        $I->see('Ampli pour instrument', '.advertisement-item');
        $I->dontSee('Table en bois massif');
    }

    public function searchValueAndTitleAreDisplayed(ApplicationTester $I): void
    {
        $I->amOnRoute('app_advertisement', ['search' => 'guitare']);

        $I->seeInField('nav input[name="search"]', 'guitare');
        $I->seeInTitle('Recherche : « guitare »');
        $I->see('Recherche : « guitare »', 'h1');
    }

    public function searchWithoutResult(ApplicationTester $I): void
    {
        $I->amOnRoute('app_advertisement', ['search' => 'trottinette']);

        $I->seeNumberOfElements('.advertisement-item', 0);
        $I->see('Aucune annonce trouvée.');
    }
}
