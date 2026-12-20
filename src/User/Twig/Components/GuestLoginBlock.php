<?php

declare(strict_types=1);

namespace App\User\Twig\Components;

use App\Block\Entity\Block;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Twig\Environment;

#[AsTwigComponent(name: 'GuestLoginBlock', template: '@theme/block/components/block.html.twig')]
class GuestLoginBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;

    public function __construct(
        private AuthenticationUtils $authenticationUtils,
        private Environment $twig,
    ) {
    }

    public function getText(): string
    {
        return $this->twig->render('@theme/user/components/guest_login_content.html.twig', [
            'lastEmail' => $this->authenticationUtils->getLastUsername(),
            'error' => $this->authenticationUtils->getLastAuthenticationError(),
        ]);
    }
}
