<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\DTO\CartItem;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    public function __construct(
        private readonly CartHandler $cartHandler,
    ) {}

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(int $id, Request $request): Response
    {
        $quantity = $request->request->getInt('quantity', 1);

        $item = new CartItem(
            productId: $id,
            quantity: $quantity,
        );

        $this->cartHandler->addToCart($item);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove')]
    public function remove(int $id): Response
    {
        $this->cartHandler->removeFromCart($id);

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        $cartItems = $this->cartHandler->getCart();
        $items = [];
        $subtotal = 0;

        foreach ($cartItems as $cartItem) {
            $product = $this->findProductById($cartItem->productId);
            if ($product) {
                $total = $cartItem->quantity * (float) $product['price'];
                $subtotal += $total;
                $items[] = [
                    'productId' => $cartItem->productId,
                    'quantity' => $cartItem->quantity,
                    'product' => $product,
                    'total' => $total,
                ];
            }
        }

        $shipping = $subtotal > 0 ? 10.00 : 0;
        $tax = $subtotal * 0.0825; // 8.25% tax
        $total = $subtotal + $shipping + $tax;

        return $this->render('pages/cart.html.twig', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
        ]);
    }

    private function findProductById(int $id): ?array
    {
        $products = [
            ['id' => 1, 'name' => 'Wireless Headphones', 'price' => '79.99', 'description' => 'Experience premium sound quality with our wireless headphones. Featuring advanced noise cancellation technology, comfortable over-ear design, and up to 30 hours of battery life.', 'sku' => 'WH-2024-001', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 2, 'name' => 'Classic Leather Jacket', 'price' => '149.99', 'description' => 'A premium leather jacket designed for style and comfort. Perfect for cool weather and evening outings.', 'sku' => 'FJ-2024-002', 'availability' => 'In Stock', 'category' => ['id' => 2, 'name' => 'Fashion'], 'image' => 'item.png'],
            ['id' => 3, 'name' => 'Smart Plant Sensor', 'price' => '34.99', 'description' => 'Monitor your plants with smart sensors that measure moisture, light, and temperature.', 'sku' => 'HG-2024-003', 'availability' => 'In Stock', 'category' => ['id' => 3, 'name' => 'Home & Garden'], 'image' => 'item.png'],
            ['id' => 4, 'name' => 'Yoga Mat Premium', 'price' => '29.99', 'description' => 'High-quality yoga mat with extra cushioning and non-slip surface.', 'sku' => 'SF-2024-004', 'availability' => 'In Stock', 'category' => ['id' => 4, 'name' => 'Sports & Fitness'], 'image' => 'item.png'],
            ['id' => 5, 'name' => 'Bluetooth Speaker', 'price' => '59.99', 'description' => 'Portable Bluetooth speaker with rich sound and long battery life.', 'sku' => 'EL-2024-005', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 6, 'name' => 'Web Development Guide', 'price' => '24.99', 'description' => 'A comprehensive guide to modern web development practices and tools.', 'sku' => 'BK-2024-006', 'availability' => 'In Stock', 'category' => ['id' => 5, 'name' => 'Books'], 'image' => 'item.png'],
            ['id' => 7, 'name' => 'Smartphone Stand', 'price' => '19.99', 'description' => 'Adjustable smartphone stand for desk and bedside use.', 'sku' => 'EL-2024-007', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 8, 'name' => 'USB-C Cable 2m', 'price' => '12.99', 'description' => 'Durable USB-C cable with fast charging support.', 'sku' => 'EL-2024-008', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 9, 'name' => 'Wireless Mouse', 'price' => '29.99', 'description' => 'Ergonomic wireless mouse with long battery life.', 'sku' => 'EL-2024-009', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 10, 'name' => 'Mechanical Keyboard', 'price' => '89.99', 'description' => 'Mechanical keyboard with tactile switches and RGB lighting.', 'sku' => 'EL-2024-010', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 11, 'name' => 'Webcam HD 1080p', 'price' => '49.99', 'description' => 'High-definition webcam for streaming and video calls.', 'sku' => 'EL-2024-011', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 12, 'name' => 'Power Bank 20000mAh', 'price' => '39.99', 'description' => 'High-capacity power bank for charging on the go.', 'sku' => 'EL-2024-012', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
            ['id' => 13, 'name' => 'Smart Watch Pro', 'price' => '199.99', 'description' => 'Smart watch with fitness tracking, notifications, and long battery life.', 'sku' => 'EL-2024-013', 'availability' => 'In Stock', 'category' => ['id' => 1, 'name' => 'Electronics'], 'image' => 'mouse.png'],
        ];

        foreach ($products as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
}