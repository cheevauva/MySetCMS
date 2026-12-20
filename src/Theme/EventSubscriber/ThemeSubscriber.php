<?php

declare(strict_types=1);

namespace App\Theme\EventSubscriber;

use App\Theme\ThemeResolver;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Twig\Loader\LoaderInterface;

class ThemeSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private ThemeResolver $themeResolver,
        #[Autowire(service: 'twig.loader.native_filesystem')]
        private LoaderInterface $loader,
        #[Autowire('%kernel.project_dir%/templates')]
        private string $templatesDir,
    ) {
    }

    #[\Override]
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => ['onKernelRequest', 20],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $currentTheme = $this->themeResolver->getCurrentTheme();
        
        $paths = [
            $this->templatesDir . '/' . $currentTheme,
            $this->templatesDir,
        ];

        $this->loader->setPaths($paths);
    }
}
