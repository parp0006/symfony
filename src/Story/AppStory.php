<?php

namespace App\Story;

use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

final class AppStory extends Story
{
    public function build(): void
    {
        UserFactory::createOne([
            'email' => 'admin@example.com',
            'firstname' => 'Admin',
            'lastname' => 'Un',
            'roles' => ['ROLE_ADMIN'],
        ]);
        UserFactory::createOne([
            'email' => 'admin2@example.com',
            'firstname' => 'Admin',
            'lastname' => 'Deux',
            'roles' => ['ROLE_ADMIN'],
        ]);
        $this->addState('user', UserFactory::createOne([
            'email' => 'user@example.com',
            'firstname' => 'Utilisateur',
            'lastname' => 'Un',
            'roles' => ['ROLE_USER'],
        ]));
        UserFactory::createOne([
            'email' => 'user2@example.com',
            'firstname' => 'Utilisateur',
            'lastname' => 'Deux',
            'roles' => ['ROLE_USER'],
        ]);

        $this->addToPool('users', UserFactory::createMany(10));
    }
}
