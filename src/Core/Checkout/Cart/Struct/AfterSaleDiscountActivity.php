<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart\Struct;

use Shopware\Core\Framework\Log\Package;
use Shopware\Core\Framework\Struct\Struct;

#[Package('checkout')]
class AfterSaleDiscountActivity extends Struct
{
    public function __construct(
        private string $afterSaleDiscountId,
        private bool $isRemovedFromCart
    ){
    }

    public function getAfterSaleDiscountId(): string
    {
        return $this->afterSaleDiscountId;
    }

    public function setAfterSaleDiscountId(string $id): void
    {
        $this->afterSaleDiscountId = $id;
    }

    public function getIsRemovedFromCart(): bool
    {
        return $this->isRemovedFromCart;
    }

    public function setIsRemovedFromCart(bool $isRemovedFromCart): void
    {
        $this->isRemovedFromCart = $isRemovedFromCart;
    }   
}