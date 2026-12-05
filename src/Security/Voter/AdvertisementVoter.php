<?php

namespace App\Security\Voter;

use App\Entity\Advertisement;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Advertisement>
 */
final class AdvertisementVoter extends Voter
{
    public const string EDIT = 'ADVERTISEMENT_EDIT';
    public const string DELETE = 'ADVERTISEMENT_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE], true)
            && $subject instanceof Advertisement;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        return match ($attribute) {
            self::EDIT, self::DELETE => $this->isOwner($subject, $user),
            default => false,
        };
    }

    private function isOwner(Advertisement $advertisement, User $user): bool
    {
        return $advertisement->getOwner()->getId() === $user->getId();
    }
}
