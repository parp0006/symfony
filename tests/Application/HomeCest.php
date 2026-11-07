<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Tests\Support\ApplicationTester;

final class HomeCest
{
    public function homeRedirectsToAdvertisementList(ApplicationTester $I): void
    {
        $I->seePageRedirectsTo('/', '/advertisement');
    }

    public function homeDisplaysAdvertisementList(ApplicationTester $I): void
    {
        $I->amOnPage('/');

        $I->seeResponseCodeIsSuccessful();
        $I->seeCurrentRouteIs('app_advertisement');
        $I->see('Liste des annonces', 'h1');
    }
}
