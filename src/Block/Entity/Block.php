<?php

declare(strict_types=1);

namespace App\Block\Entity;

use App\Block\Enum\BlockVisibility;
use App\Block\Repository\BlockRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BlockRepository::class)]
#[ORM\Table(name: 'blocks')]
class Block
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    /** @phpstan-ignore property.unusedType */
    private ?int $id = null;

    #[ORM\Column(length: 64)]
    private string $groupName = 'left_blocks';

    #[ORM\Column(length: 255)]
    private string $title = 'Простой блок';

    #[ORM\Column(length: 50)]
    private string $type = 'SimpleBlock';

    #[ORM\Column]
    private string $content = 'Простой текст';

    #[ORM\Column]
    private bool $isEnabled = true;

    #[ORM\Column(enumType: BlockVisibility::class)]
    private BlockVisibility $visibility = BlockVisibility::ALL;

    #[ORM\Column]
    private int $position = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGroupName(): string
    {
        return $this->groupName;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function isEnabled(): bool
    {
        return $this->isEnabled;
    }

    public function getVisibility(): BlockVisibility
    {
        return $this->visibility;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function setGroupName(string $groupName): void
    {
        $this->groupName = $groupName;
    }

    public function setIsEnabled(bool $enabled): static
    {
        $this->isEnabled = $enabled;

        return $this;
    }

    public function setVisibility(BlockVisibility $visibility): static
    {
        $this->visibility = $visibility;

        return $this;
    }
}
