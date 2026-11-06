<?php

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
use App\Tests\Support\ApplicationTester;

class ListCest
{
    public function _before(ApplicationTester $I): void
    {
        AdvertisementFactory::truncate();
        CategoryFactory::truncate();
    }

    public function testEmptyAdvertisementList(ApplicationTester $I): void
    {
        $I->amOnRoute('app_advertisement');

        $I->seeResponseCodeIs(200);
        $I->see('Liste des annonces', 'h1');
        $I->see('Aucune annonce trouvée.');
        $I->seeNumberOfElements('.advertisement-item', 0);
        $I->dontSeeElement('.pagination');
    }

    public function testPaginationAdvertisementList(ApplicationTester $I): void
    {
        AdvertisementFactory::createMany(20);

        $I->amOnRoute('app_advertisement');

        $I->seeResponseCodeIs(200);
        $I->dontSee('Aucune annonce trouvée.');
        $I->seeNumberOfElements('.advertisement-item', 15);
        $I->seeElement('.pagination');
        $I->see('Suivant', '.pagination');

        $I->click('2', '.pagination');

        $I->seeResponseCodeIs(200);
        $I->seeCurrentUrlEquals('/advertisement?page=2');
        $I->seeNumberOfElements('.advertisement-item', 5);
        $I->see('Précédent', '.pagination');
    }
}
