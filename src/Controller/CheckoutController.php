<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CheckoutController extends AbstractController
{
    #[Route('/checkout', name: 'app_checkout')]
    public function index(
        RequestStack $requestStack,
        ProductRepository $productRepository,
        EntityManagerInterface $em
    ): Response {
        $cart = $requestStack->getSession()->get('cart', []);

        if (empty($cart)) {
            return $this->redirectToRoute('app_cart');
        }

        $order = new Order();
        $order->setUser($this->getUser());
        $order->setStatus('pending');
        $order->setCreatedAt(new \DateTimeImmutable());

        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $item = new OrderItem();
                $item->setProduct($product);
                $item->setQuantity($quantity);
                $item->setUnitPrice($product->getPrice());
                $item->setOrder($order);
                $em->persist($item);
                $total += $product->getPrice() * $quantity;
            }
        }

        $order->setTotal($total);
        $em->persist($order);
        $em->flush();

        $requestStack->getSession()->remove('cart');

        return $this->redirectToRoute('app_order_success');
    }

    #[Route('/order/success', name: 'app_order_success')]
    public function success(): Response
    {
        return $this->render('checkout/success.html.twig');
    }
}