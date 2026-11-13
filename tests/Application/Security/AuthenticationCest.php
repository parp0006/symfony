<?php

namespace App\Tests\Application\Security;

use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class AuthenticationCest
{
    public function loginSucceeds(ApplicationTester $I): void
    {
        UserFactory::createOne(['email' => 'login@example.com', 'password' => 'test']);

        $I->amOnPage('/login');
        $I->fillField('_username', 'login@example.com');
        $I->fillField('_password', 'test');
        $I->click('Se connecter');

        $I->seeAuthentication();
        $I->see('Déconnexion');
    }

    public function logoutSucceeds(ApplicationTester $I): void
    {
        $user = UserFactory::createOne(['email' => 'logout@example.com']);

        $I->amLoggedInAs($user);
        $I->amOnPage('/');
        $I->click('Déconnexion');

        $I->dontSeeAuthentication();
    }

    public function loginFailsWithWrongCredentials(ApplicationTester $I): void
    {
        UserFactory::createOne(['email' => 'wrong@example.com', 'password' => 'test']);

        $I->amOnPage('/login');
        $I->fillField('_username', 'wrong@example.com');
        $I->fillField('_password', 'mauvais-mot-de-passe');
        $I->click('Se connecter');

        $I->seeCurrentUrlEquals('/login');
        $I->see('Identifiants invalides.');
        $I->dontSeeAuthentication();
    }
}
