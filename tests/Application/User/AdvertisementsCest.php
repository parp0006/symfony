<?php

namespace App\Tests\Application\User;

use App\Factory\AdvertisementFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

class AdvertisementsCest
{
    public function _before(ApplicationTester $I): void
    {
        AdvertisementFactory::repository()->truncate();
    }

    public function testUserAdvertisementsAreListed(ApplicationTester $I): void
    {
        $user = UserFactory::createOne(['firstname' => 'Gertrude']);
        AdvertisementFactory::createMany(3, ['owner' => $user]);
        AdvertisementFactory::createMany(2, ['owner' => UserFactory::createOne()]);

        $I->amOnPage('/user/'.$user->getId().'/advertisements');

        $I->seeResponseCodeIs(200);
        $I->see('Annonces de Gertrude', 'h1');
        $I->seeNumberOfElements('.advertisement-item', 3);
    }

    public function testMyAdvertisementsTitleForLoggedInUser(ApplicationTester $I): void
    {
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/');
        $I->click('Mes annonces');

        $I->seeCurrentUrlEquals('/user/'.$user->getId().'/advertisements');
        $I->see('Mes annonces', 'h1');
    }
}
