<?php

declare(strict_types=1);

namespace App\Block\Twig\Components;

use App\Block\Entity\Block;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(name: 'SimpleBlock', template: '@theme/block/components/block.html.twig')]
class SimpleBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;

    public function getText(): string
    {
        return $this->block->getContent();
    }
}
