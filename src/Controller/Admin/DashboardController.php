<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use App\Ban\Controller\BannedIpCrudController;
use App\SmartFrase\Controller\SmartFraseCrudController;
use App\Block\Controller\BlockCrudController;
use App\User\Controller\UserCrudController;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    #[\Override]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[\Override]
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('App');
    }

    #[\Override]
    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(BannedIpCrudController::class, 'Заблокированные IP', 'fas fa-list');
        yield MenuItem::linkTo(SmartFraseCrudController::class, 'Умные фразы (Случайный умник)', 'fas fa-list');
        yield MenuItem::linkTo(BlockCrudController::class, 'Блоки', 'fas fa-list');
        yield MenuItem::linkTo(UserCrudController::class, 'Пользователи', 'fas fa-list');
    }
}
