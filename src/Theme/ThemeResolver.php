<?php

declare(strict_types=1);

namespace App\Theme;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RequestStack;

class ThemeResolver
{
    public const COOKIE_NAME = 'app_theme';

    /**
     * @param string[] $availableThemes
     */
    public function __construct(
        private RequestStack $requestStack,
        #[Autowire('%app.themes%')]
        private array $availableThemes,
        #[Autowire('%app.default_theme%')]
        private string $defaultTheme,
    ) {
    }

    public function getCurrentTheme(): string
    {
        $request = $this->requestStack->getCurrentRequest();
        
        if ($request === null) {
            return $this->defaultTheme;
        }

        $theme = (string) $request->cookies->get(self::COOKIE_NAME, '');

        if ($theme !== '' && in_array($theme, $this->availableThemes, true)) {
            return $theme;
        }

        return $this->defaultTheme;
    }

    /**
     * @return string[]
     */
    public function getAvailableThemes(): array
    {
        return $this->availableThemes;
    }

    public function isValidTheme(string $theme): bool
    {
        return in_array($theme, $this->availableThemes, true);
    }
}
