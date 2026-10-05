<?php

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;

class ListCest
{
    public function _before(\ApplicationTester $I): void
    {
        AdvertisementFactory::repository()->truncate();
    }

    public function testEmptyList(\ApplicationTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Aucune annonce trouvée');
    }

    public function testPaginationWithTwentyAds(\ApplicationTester $I): void
    {
        CategoryFactory::createOne();
        AdvertisementFactory::createMany(20);

        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->seeNumberOfElements('.card', 15);
        $I->click('2');
        $I->seeNumberOfElements('.card', 5);
    }
}
