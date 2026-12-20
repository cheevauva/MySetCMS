<?php

declare(strict_types=1);

namespace App\Theme\Twig\Components;

use App\Block\Entity\Block;
use App\Theme\ThemeResolver;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Twig\Environment;

#[AsTwigComponent(name: 'ThemeSwitcherBlock', template: '@theme/block/components/block.html.twig')]
class ThemeSwitcherBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;

    public function __construct(
        private ThemeResolver $themeResolver,
        private Environment $twig,
    ) {
    }

    public function getText(): string
    {
        return $this->twig->render('@theme/theme/components/switcher_content.html.twig', [
            'themes' => $this->themeResolver->getAvailableThemes(),
            'currentTheme' => $this->themeResolver->getCurrentTheme(),
        ]);
    }
}

