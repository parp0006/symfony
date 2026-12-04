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

    public function navbarShowsLoginWhenLoggedOut(ApplicationTester $I): void
    {
        $I->amOnPage('/');

        $I->seeLink('Connexion', '/login');
        $I->dontSeeLink('Déconnexion');
        $I->dontSeeLink('Créer une annonce');
    }

    public function navbarShowsLogoutWhenLoggedIn(ApplicationTester $I): void
    {
        $I->amLoggedInAs(UserFactory::createOne());

        $I->amOnPage('/');

        $I->seeLink('Déconnexion', '/logout');
        $I->seeLink('Créer une annonce', '/advertisement/new');
        $I->dontSeeLink('Connexion');
    }

    public function testCreateAdvertisementFailsWhenLoggedOut(ApplicationTester $I): void
    {
        $I->amOnPage('/advertisement/new');

        $I->seeCurrentUrlEquals('/login');
        $I->dontSeeAuthentication();
        $I->dontSeeElement('form[name="advertisement"]');
    }
}
