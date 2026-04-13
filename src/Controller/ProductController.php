<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'app_products')]
    public function index(ProductRepository $repository): Response
    {
        $products = $repository->findAll();

        return $this->render('product/index.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/products/{id}', name: 'app_product_show')]
    public function show(Product $product): Response
    {
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/products/category/{slug}', name: 'app_products_by_category')]
public function byCategory(string $slug, CategoryRepository $categoryRepository, ProductRepository $productRepository): Response
{
    $category = $categoryRepository->findOneBy(['slug' => $slug]);

    if (!$category) {
        throw $this->createNotFoundException('Catégorie introuvable.');
    }

    $products = $productRepository->findBy(['category' => $category]);

    return $this->render('product/index.html.twig', [
        'products' => $products,
        'category' => $category,
    ]);
}
}