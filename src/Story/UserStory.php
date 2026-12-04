<?php

namespace App\Story;

use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

final class UserStory extends Story
{
    public function build(): void
    {
        UserFactory::createOne([
            'email' => 'admin@example.com',
            'roles' => ['ROLE_ADMIN'],
            'password' => password_hash('test', PASSWORD_DEFAULT),
            'firstName' => 'Admin',
            'lastName' => 'A1',
        ]);

        UserFactory::createOne([
            'email' => 'admin2@example.com',
            'roles' => ['ROLE_ADMIN'],
            'password' => password_hash('test', PASSWORD_DEFAULT),
            'firstName' => 'Admin2',
            'lastName' => 'A2',
        ]);

        UserFactory::createOne([
            'email' => 'user@example.com',
            'roles' => ['ROLE_USER'],
            'password' => password_hash('test', PASSWORD_DEFAULT),
            'firstName' => 'User',
            'lastName' => 'U1',
        ]);

        UserFactory::createOne([
            'email' => 'user2@example.com',
            'roles' => ['ROLE_USER'],
            'password' => password_hash('test', PASSWORD_DEFAULT),
            'firstName' => 'User2',
            'lastName' => 'U2',
        ]);

        UserFactory::createMany(10, [
            'roles' => ['ROLE_USER'],
            'password' => password_hash('test', PASSWORD_DEFAULT),
        ]);
    }
}
