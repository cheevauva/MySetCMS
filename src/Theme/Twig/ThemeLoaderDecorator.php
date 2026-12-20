<?php

declare(strict_types=1);

namespace App\Theme\Twig;

use App\Theme\ThemeResolver;
use Twig\Loader\LoaderInterface;
use Twig\Source;

class ThemeLoaderDecorator implements LoaderInterface
{
    private const string THEME_PREFIX = '@theme/';

    public function __construct(
        private LoaderInterface $innerLoader,
        private ThemeResolver $themeResolver,
    ) {
    }

    #[\Override]
    public function getSourceContext(string $name): Source
    {
        return $this->innerLoader->getSourceContext($this->resolveTemplateName($name));
    }

    #[\Override]
    public function getCacheKey(string $name): string
    {
        return $this->innerLoader->getCacheKey($this->resolveTemplateName($name));
    }

    #[\Override]
    public function isFresh(string $name, int $time): bool
    {
        return $this->innerLoader->isFresh($this->resolveTemplateName($name), $time);
    }

    #[\Override]
    public function exists(string $name): bool
    {
        return $this->innerLoader->exists($this->resolveTemplateName($name));
    }

    private function resolveTemplateName(string $name): string
    {
        if (!str_starts_with($name, self::THEME_PREFIX)) {
            return $name;
        }

        $relativePath = substr($name, strlen(self::THEME_PREFIX));
        $currentTheme = $this->themeResolver->getCurrentTheme();
        $themedName = sprintf('@%s/%s', $currentTheme, $relativePath);

        if ($this->innerLoader->exists($themedName)) {
            return $themedName;
        }

        return $themedName;
    }
}
