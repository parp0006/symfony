<?php

namespace App\Tests\Application;

use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;
use Codeception\Example;

class AvailabilityCest
{
    /**
     * @dataProvider pageProvider
     *
     * @group available
     *
     * @param Example<array{url: string}> $example
     */
    public function pageIsAvailable(ApplicationTester $I, Example $example): void
    {
        $I->amOnPage($example['url']);
        $I->seeResponseCodeIsSuccessful();
    }

    /**
     * @group available
     */
    public function userAdvertisementsPageIsAvailable(ApplicationTester $I): void
    {
        $user = UserFactory::createOne();

        $I->amOnPage('/user/'.$user->getId().'/advertisements');
        $I->seeResponseCodeIsSuccessful();
    }

    /**
     * @return array<int, array{url: string}>
     */
    protected function pageProvider(): array
    {
        return [
            ['url' => '/'],
            ['url' => '/advertisement'],
            ['url' => '/advertisement/new'],
            ['url' => '/category'],
            ['url' => '/login'],
            ['url' => '/logout'],
        ];
    }
}
