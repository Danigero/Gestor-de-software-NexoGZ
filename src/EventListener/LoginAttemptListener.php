<?php

namespace App\EventListener;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Security\AppCustomAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Security\Core\Exception\BadCredentialsException;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Event\LoginFailureEvent;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

final class LoginAttemptListener
{
    public function __construct(
        private UserRepository $userRepository,
        private EntityManagerInterface $entityManager,
    ) {
    }

    #[AsEventListener(event: LoginFailureEvent::class)]
    public function onLoginFailure(LoginFailureEvent $event): void
    {
        $passport = $event->getPassport();
        if (
            !$event->getAuthenticator() instanceof AppCustomAuthenticator
            || !$event->getException() instanceof BadCredentialsException
            || $passport === null
            || !$passport->hasBadge(UserBadge::class)
        ) {
            return;
        }

        $email = $passport->getBadge(UserBadge::class)->getUserIdentifier();
        if ($this->userRepository->findOneBy(['email' => $email]) instanceof User) {
            $this->userRepository->recordFailedLogin($email);
        }
    }

    #[AsEventListener(event: LoginSuccessEvent::class)]
    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();
        if ($event->getAuthenticator() instanceof AppCustomAuthenticator && $user instanceof User) {
            $user->resetFailedLoginAttempts();
            $this->entityManager->flush();
        }
    }
}
