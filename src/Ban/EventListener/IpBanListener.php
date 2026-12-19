<?php

declare(strict_types=1);

namespace App\Ban\EventListener;

use App\Ban\Repository\BannedIpRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::REQUEST, priority: 256)]
final readonly class IpBanListener
{
    public function __construct(
        private BannedIpRepository $bannedIpRepository,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $clientIp = $event->getRequest()->getClientIp();

        if ($clientIp !== null && $this->bannedIpRepository->isIpBanned($clientIp)) {
            $event->setResponse(
                new Response('Доступ с вашего IP-адреса временно или навсегда ограничен.', Response::HTTP_FORBIDDEN)
            );
        }
    }
}
