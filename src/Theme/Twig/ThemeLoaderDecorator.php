<?php

declare(strict_types=1);

namespace App\Theme\Twig;

use App\Theme\ThemeResolver;
use Twig\Loader\FilesystemLoader;
use Twig\Loader\LoaderInterface;
use Twig\Source;

class ThemeLoaderDecorator implements LoaderInterface
{
    public function __construct(
        private LoaderInterface $innerLoader,
        private ThemeResolver $themeResolver,
    ) {
    }
    
    /**
     * @param string[] $paths
     */
    public function setPaths(array $paths): void
    {
        if ($this->innerLoader instanceof FilesystemLoader) {
            $this->innerLoader->setPaths($paths);
        }
    }

    #[\Override]
    public function getCacheKey(string $name): string
    {
        return $this->themeResolver->getCurrentTheme() . ':' . $this->innerLoader->getCacheKey($name);
    }

    #[\Override]
    public function getSourceContext(string $name): Source
    {
        return $this->innerLoader->getSourceContext($name);
    }

    #[\Override]
    public function isFresh(string $name, int $time): bool
    {
        return $this->innerLoader->isFresh($name, $time);
    }

    #[\Override]
    public function exists(string $name): bool
    {
        return $this->innerLoader->exists($name);
    }
}
