<?php

namespace App\Controller\Admin;
use App\Controller\Admin\ProductCrudController;
use App\Controller\Admin\CategoryCrudController;
use App\Controller\Admin\OrderCrudController;
use App\Controller\Admin\UserCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(private AdminUrlGenerator $adminUrlGenerator) {}

    public function index(): Response
    {
        $url = $this->adminUrlGenerator
            ->setController(ProductCrudController::class)
            ->setAction('index')
            ->generateUrl();

        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Cocolatie');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToUrl('Produits', 'fa fa-box', $this->adminUrlGenerator->setController(ProductCrudController::class)->setAction('index')->generateUrl());
        yield MenuItem::linkToUrl('Catégories', 'fa fa-tag', $this->adminUrlGenerator->setController(CategoryCrudController::class)->setAction('index')->generateUrl());
        yield MenuItem::linkToUrl('Commandes', 'fa fa-shopping-cart', $this->adminUrlGenerator->setController(OrderCrudController::class)->setAction('index')->generateUrl());
        yield MenuItem::linkToUrl('Utilisateurs', 'fa fa-user', $this->adminUrlGenerator->setController(UserCrudController::class)->setAction('index')->generateUrl());
    }
}