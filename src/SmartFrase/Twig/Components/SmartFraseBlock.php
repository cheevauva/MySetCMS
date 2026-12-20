<?php

declare(strict_types=1);

namespace App\SmartFrase\Twig\Components;

use App\Block\Entity\Block;
use App\SmartFrase\Repository\SmartFraseRepository;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;
use Twig\Environment;

#[AsTwigComponent(name: 'SmartFraseBlock', template: '@theme/block/components/block.html.twig')]
class SmartFraseBlock
{
    /** @psalm-suppress PropertyNotSetInConstructor */
    public Block $block;

    public function __construct(
        private SmartFraseRepository $smartFraseRepository,
        private Environment $twig,
    ) {
    }

    public function getText(): string
    {
        return $this->twig->render('@theme/smart_frase/components/frase_content.html.twig', [
            'frase' => $this->smartFraseRepository->findRandom(),
        ]);
    }
}
