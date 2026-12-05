<?php

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

class CRUDCest
{
    public function _before(ApplicationTester $I): void
    {
        AdvertisementFactory::repository()->truncate();
    }

    public function testCreateAdvertisement(ApplicationTester $I): void
    {
        $category = CategoryFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/advertisement/new');
        $I->seeResponseCodeIs(200);

        $I->submitForm('form[name="advertisement"]', [
            'advertisement[title]' => 'Voiture d\'occasion',
            'advertisement[description]' => 'En excellent état de marche.',
            'advertisement[price]' => 4500,
            'advertisement[location]' => 'Paris',
            'advertisement[category]' => $category->getId(),
        ]);

        $I->see('Voiture d\'occasion');
    }

    public function testCreatedAdvertisementIsOwnedByLoggedInUser(ApplicationTester $I): void
    {
        $category = CategoryFactory::createOne();
        UserFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user);

        $I->amOnPage('/advertisement/new');
        $I->submitForm('form[name="advertisement"]', [
            'advertisement[title]' => 'Annonce du propriétaire',
            'advertisement[description]' => 'Une annonce créée par un utilisateur connecté.',
            'advertisement[price]' => 10,
            'advertisement[location]' => 'Reims',
            'advertisement[category]' => $category->getId(),
        ]);

        $advertisement = AdvertisementFactory::repository()->findOneBy(['title' => 'Annonce du propriétaire']);
        $I->assertNotNull($advertisement);
        $I->assertSame($user->getId(), $advertisement->getOwner()->getId());
    }

    public function testShowAdvertisement(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne(['firstname' => 'Gertrude']);
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Vélo de course',
            'description' => 'Léger et rapide.',
            'price' => 300,
            'owner' => $owner,
        ]);

        $I->amOnPage('/advertisement/'.$advertisement->getId());
        $I->seeResponseCodeIs(200);
        $I->see('Vélo de course');
        $I->see('Léger et rapide.');
        $I->seeLink('Gertrude', '/user/'.$owner->getId().'/advertisements');
    }

    public function testEditAdvertisement(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Ancien titre',
            'description' => 'Ancienne description',
            'price' => 100,
            'owner' => $owner,
        ]);
        $I->amLoggedInAs($owner);

        $I->amOnPage('/advertisement/'.$advertisement->getId());
        $I->click('Éditer');
        $I->seeResponseCodeIs(200);

        $I->submitForm('form[name="advertisement"]', [
            'advertisement[title]' => 'Titre mis à jour',
            'advertisement[description]' => 'Description mise à jour',
            'advertisement[price]' => 150,
        ]);

        $I->see('Titre mis à jour');
    }

    public function testDeleteAdvertisement(ApplicationTester $I): void
    {
        $owner = UserFactory::createOne();
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Annonce à supprimer',
            'owner' => $owner,
        ]);
        $id = $advertisement->getId();
        $I->amLoggedInAs($owner);

        $I->amOnPage('/advertisement/'.$id);
        $I->seeResponseCodeIs(200);
        $I->click('Supprimer');
        $I->amOnPage('/advertisement');
        $I->seeResponseCodeIs(200);
        $I->amOnPage('/advertisement/'.$id);
        $I->seeResponseCodeIs(404);
    }

    public function testEditAndDeleteButtonsAreHiddenFromNonOwner(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne(['owner' => UserFactory::createOne()]);
        $I->amLoggedInAs(UserFactory::createOne());

        $I->amOnPage('/advertisement/'.$advertisement->getId());
        $I->seeResponseCodeIs(200);
        $I->dontSeeLink('Éditer');
        $I->dontSee('Supprimer', 'button');
    }

    public function testNonOwnerCannotEditAdvertisement(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne(['owner' => UserFactory::createOne()]);
        $I->amLoggedInAs(UserFactory::createOne());

        $I->amOnPage('/advertisement/'.$advertisement->getId().'/edit');
        $I->seeResponseCodeIs(403);
    }

    public function testNonOwnerCannotDeleteAdvertisement(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne(['owner' => UserFactory::createOne()]);
        $id = $advertisement->getId();
        $I->amLoggedInAs(UserFactory::createOne());

        $I->sendAjaxPostRequest('/advertisement/'.$id);
        $I->seeResponseCodeIs(403);

        $I->amOnPage('/advertisement/'.$id);
        $I->seeResponseCodeIs(200);
    }
}
