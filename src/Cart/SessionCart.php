<?php

namespace App\Cart;

use App\DTO\CartItem;
use Symfony\Component\HttpFoundation\RequestStack;

class SessionCart implements CartInterface
{
    private const CART_KEY = 'cart';

    public function __construct(
        private readonly RequestStack $requestStack,
    ) {}

    public function add(CartItem $item): void
    {
        $cart = $this->getItems();
        $cart[$item->productId] = $item;
        $this->save($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getItems();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function getItems(): array
    {
        return $this->requestStack
            ->getSession()
            ->get(self::CART_KEY, []);
    }

    public function clear(): void
    {
        $this->save([]);
    }

    private function save(array $cart): void
    {
        $this->requestStack
            ->getSession()
            ->set(self::CART_KEY, $cart);
    }
}