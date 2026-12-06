<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount;

use Shopware\Core\Checkout\Order\OrderEntity;
use Shopware\Core\Content\Product\ProductEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductEntity;

class AfterSaleDiscountEntity extends Entity
{
    use EntityIdTrait;

    protected string $afterSaleProductId;

    protected ?AfterSaleProductEntity $afterSaleProduct;

    protected ?OrderEntity $order;

    protected ?OrderEntity $discountedOrder;

    protected ?ProductEntity $promotedProduct;

    protected string $orderId;

    protected string $customerId;

    protected ?string $discountedOrderId;

    protected string $productId;

    protected string $promotedProductId;

    protected string $discountCode;

    protected int $discountExpiration;

    protected string $discountType;

    protected int $percentageDiscount;

    protected bool $active;

    public function getAfterSaleProductId(): string
    {
        return $this->afterSaleProductId;
    }

    public function setAfterSaleProductId(string $afterSaleProductId): void
    {
        $this->afterSaleProductId = $afterSaleProductId;
    }

    public function getAfterSaleProduct(): ?AfterSaleProductEntity
    {
        return $this->afterSaleProduct;
    }

    public function setAfterSaleProduct(AfterSaleProductEntity $afterSaleProduct): void
    {
        $this->afterSaleProduct = $afterSaleProduct;
    }

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $active): void
    {
        $this->active = $active;
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function setCustomerId(string $customerId): void
    {
        $this->customerId = $customerId;
    }

    public function getProductId(): string
    {
        return $this->productId;
    }

    public function setProductId(string $productId): void
    {
        $this->productId = $productId;
    }

    public function getOrder(): ?OrderEntity
    {
        return $this->order;
    }

    public function setOrder(?OrderEntity $order): void
    {
        $this->order = $order;
    }

    public function getDiscountedOrder(): ?OrderEntity
    {
        return $this->discountedOrder;
    }

    public function setDiscountedOrder(?OrderEntity $discountedOrder): void
    {
        $this->discountedOrder = $discountedOrder;
    }


    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function setOrderId(string $orderId): void
    {
        $this->orderId = $orderId;
    }


    public function getPercentageDiscount(): ?int
    {
        return $this->percentageDiscount;
    }

    public function setPercentageDiscount(?int $percentageDiscount): void
    {
        $this->percentageDiscount = $percentageDiscount;
    }

    public function getDiscountExpiration(): ?int
    {
        return $this->discountExpiration;
    }

    public function setDiscountExpiration(?int $discountExpiration): void
    {
        $this->discountExpiration = $discountExpiration;
    }

    public function getDiscountType(): ?string
    {
        return $this->discountType;
    }

    public function setDiscountType(?string $discountType): void
    {
        $this->discountType = $discountType;
    }

    public function getPromotedProductId(): string
    {
        return $this->promotedProductId;
    }

    public function setPromotedProductId(string $promotedProductId): void
    {
        $this->promotedProductId = $promotedProductId;
    }

    public function getDiscountCode(): string
    {
        return $this->discountCode;
    }

    public function setDiscountCode(string $discountCode): void
    {
        $this->discountCode = $discountCode;
    }

     public function getDiscountedOrderId(): ?string
    {
        return $this->discountedOrderId;
    }

    public function setDiscountedOrderId(?string $discountedOrderId): void
    {
        $this->discountedOrderId = $discountedOrderId;
    }

    public function getPromotedProduct(): ?ProductEntity
    {
        return $this->promotedProduct;
    }

    public function setPromotedProduct(ProductEntity $promotedProduct): void
    {
        $this->promotedProduct = $promotedProduct;
    }
}