<?php

declare(strict_types=1);

namespace App\Theme\Controller;

use App\Theme\ThemeResolver;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ThemeController extends AbstractController
{
    #[Route('/theme/switch', name: 'app_theme_switch', methods: ['POST'])]
    public function switch(Request $request, ThemeResolver $themeResolver): Response
    {
        $theme = (string) $request->request->get('theme', '');
        
        if (!$themeResolver->isValidTheme($theme)) {
            throw $this->createNotFoundException('Тема не найдена');
        }

        $referer = $request->headers->get('referer');
        $response = !empty($referer) ? $this->redirect($referer) : $this->redirectToRoute('app_home');

        $cookie = Cookie::create(ThemeResolver::COOKIE_NAME)
            ->withValue($theme)
            ->withExpires(new \DateTimeImmutable('+1 year')->getTimestamp())
            ->withPath('/')
            ->withSameSite(Cookie::SAMESITE_LAX);

        $response->headers->setCookie($cookie);

        return $response;
    }
}
