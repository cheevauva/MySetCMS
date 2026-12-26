<?php

declare(strict_types=1);

namespace App\User\Twig\Components;

use App\Block\Entity\Block;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Twig\Environment;

#[AsTwigComponent(name: 'PanelBlock', template: '@theme/block/components/block.html.twig')]
class PanelBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;

    public function __construct(
        private readonly Security $security,
        private Environment $twig,
    ) {
    }

    public function getUser(): ?UserInterface
    {
        return $this->security->getUser();
    }

    public function isAdmin(): bool
    {
        return $this->security->isGranted('ROLE_ADMIN');
    }

    public function getTotalMessagesCount(): int
    {
        return 0;
    }

    public function getUnreadMessagesCount(): int
    {
        return 0;
    }

    public function getText(): string
    {
        return $this->twig->render('@theme/user/components/panel_content.html.twig', [
             'this' => $this,
        ]);
    }
}
