<?php

declare(strict_types=1);

namespace App\Twig\Components;

use App\Block\Entity\Block;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(template: '@theme/block/components/block.html.twig')]
class EmptyBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;
    public string $text = 'Here you can place your HTML code';
}
