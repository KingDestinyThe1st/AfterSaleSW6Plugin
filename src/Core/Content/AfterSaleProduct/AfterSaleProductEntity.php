<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleProduct;

use Shopware\Core\Content\Product\ProductEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;

class AfterSaleProductEntity extends Entity
{
    use EntityIdTrait;

    protected ?bool $active;

    protected string $productId;

    protected ?string $promotedProductId;

    protected ?ProductEntity $promotedProduct;

    protected ?bool $autoAddProductToCart;

    protected ?bool $autoAddDiscountToCart;

    protected ?int $percentageDiscount;

    protected ?int $discountExpiration;

    protected ?string $discountType;

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $active): void
    {
        $this->active = $active;
    }

    public function getProductId(): string
    {
        return $this->productId;
    }

    public function setProductId(string $productId): void
    {
        $this->productId = $productId;
    }

    public function getPromotedProductId(): ?string
    {
        return $this->promotedProductId;
    }

    public function setPromotedProductId(?string $promotedProductId): void
    {
        $this->promotedProductId = $promotedProductId;
    }

    public function getAutoAddProductToCart(): ?bool
    {
        return $this->autoAddProductToCart;
    }

    public function setAutoAddProductToCart(?bool $autoAddProductToCart): void
    {
        $this->autoAddProductToCart = $autoAddProductToCart;
    }

    public function getAutoAddDiscountToCart(): ?bool
    {
        return $this->autoAddDiscountToCart;
    }

    public function setAutoAddDiscountToCart(?bool $autoAddDiscountToCart): void
    {
        $this->autoAddDiscountToCart = $autoAddDiscountToCart;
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

    public function getPromotedProduct(): ?ProductEntity
    {
        return $this->promotedProduct;
    }

    public function setPromotedProduct(?ProductEntity $promotedProduct): void
    {
        $this->promotedProduct = $promotedProduct;
    }


}