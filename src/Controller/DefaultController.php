<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('pages/index.html.twig');
    }

    #[Route('/login', name: 'app_login')]
    public function login(): Response
    {
        return $this->render('pages/login.html.twig');
    }

    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response
    {
        return $this->render('pages/profile.html.twig');
    }

    #[Route('/product/{id}', name: 'app_product_details')]
    public function productDetails(int $id): Response
    {
        $product = $this->findProductById($id);

        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        return $this->render('pages/product_details.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function browseCategories(): Response
    {
        return $this->render('pages/browse_categories.html.twig', [
            'categories' => $this->getCategories(),
        ]);
    }

    #[Route('/category/{id}/products', name: 'app_products_by_category')]
    public function productsByCategory(int $id): Response
    {
        $category = $this->findCategoryById($id);

        if (!$category) {
            throw $this->createNotFoundException('Category not found');
        }

        return $this->render('pages/products_by_category.html.twig', [
            'products' => $this->getProductsByCategory($id),
            'category' => $category,
        ]);
    }

    private function getCategories(): array
    {
        return [
            ['id' => 1, 'name' => 'Electronics', 'description' => 'Headphones, speakers, gadgets and more', 'productCount' => 12],
            ['id' => 2, 'name' => 'Fashion', 'description' => 'Clothing, accessories and footwear', 'productCount' => 18],
            ['id' => 3, 'name' => 'Home & Garden', 'description' => 'Furniture, decor and gardening tools', 'productCount' => 15],
            ['id' => 4, 'name' => 'Sports & Fitness', 'description' => 'Workout gear, yoga mats and equipment', 'productCount' => 10],
            ['id' => 5, 'name' => 'Books', 'description' => 'Fiction, non-fiction and educational', 'productCount' => 8],
            ['id' => 6, 'name' => 'Beauty & Health', 'description' => 'Skincare, cosmetics and wellness', 'productCount' => 14],
            ['id' => 7, 'name' => 'Toys & Games', 'description' => 'Fun for kids and family entertainment', 'productCount' => 20],
            ['id' => 8, 'name' => 'Automotive', 'description' => 'Car accessories and maintenance tools', 'productCount' => 9],
            ['id' => 9, 'name' => 'Pet Supplies', 'description' => 'Food, toys and accessories for pets', 'productCount' => 11],
        ];
    }

    private function getProducts(): array
    {
        return [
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
    }

    private function findCategoryById(int $id): ?array
    {
        foreach ($this->getCategories() as $category) {
            if ($category['id'] === $id) {
                return $category;
            }
        }

        return null;
    }

    private function findProductById(int $id): ?array
    {
        foreach ($this->getProducts() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    private function getProductsByCategory(int $categoryId): array
    {
        return array_values(array_filter($this->getProducts(), function (array $product) use ($categoryId) {
            return $product['category']['id'] === $categoryId;
        }));
    }
}