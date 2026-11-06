<?php

namespace App\Tests\Application\Advertisement;

use App\Factory\AdvertisementFactory;
use App\Factory\CategoryFactory;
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

    public function testShowAdvertisement(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Vélo de course',
            'description' => 'Léger et rapide.',
            'price' => 300,
        ]);

        $I->amOnPage('/advertisement/'.$advertisement->getId());
        $I->seeResponseCodeIs(200);
        $I->see('Vélo de course');
        $I->see('Léger et rapide.');
    }

    public function testEditAdvertisement(ApplicationTester $I): void
    {
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Ancien titre',
            'description' => 'Ancienne description',
            'price' => 100,
        ]);

        $I->amOnPage('/advertisement/'.$advertisement->getId().'/edit');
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
        $advertisement = AdvertisementFactory::createOne([
            'title' => 'Annonce à supprimer',
        ]);
        $id = $advertisement->getId();

        $I->amOnPage('/advertisement/'.$id);
        $I->seeResponseCodeIs(200);
        $I->click('Supprimer');
        $I->amOnPage('/advertisement');
        $I->seeResponseCodeIs(200);
        $I->amOnPage('/advertisement/'.$id);
        $I->seeResponseCodeIs(404);
    }
}
