<?php 

namespace App\DTO;
class CartItem
{

    public function __construct(
        public readonly int $productId,
        public readonly int $quantity,
        )
    {}

}