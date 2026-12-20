<?php

declare(strict_types=1);

namespace App\Block\Twig\Components;

use App\Block\Entity\Block;
use App\Block\Enum\BlockVisibility;
use App\Block\Repository\BlockRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent(name: 'BlockGroup', template: '@theme/block/components/block_group.html.twig')]
class BlockGroup
{
    public string $group = 'left_blocks';

    public function __construct(
        private BlockRepository $blockRepository,
        private Security $security,
    ) {
    }

    /**
     * @return Block[]
     */
    public function getBlocks(): array
    {
        return $this->blockRepository->findActiveByGroup(
            $this->group,
            $this->resolveAllowedVisibilities()
        );
    }

    /**
     * @return array<BlockVisibility>
     */
    private function resolveAllowedVisibilities(): array
    {
        $visibilities = [
            BlockVisibility::ALL
        ];

        if ($this->security->getUser() === null) {
            return [
                ...$visibilities,
                BlockVisibility::GUEST,
            ];
        }

        $visibilities[] = BlockVisibility::USER;

        if ($this->security->isGranted('ROLE_ADMIN')) {
            $visibilities[] = BlockVisibility::ADMIN;
        }

        return $visibilities;
    }
}
