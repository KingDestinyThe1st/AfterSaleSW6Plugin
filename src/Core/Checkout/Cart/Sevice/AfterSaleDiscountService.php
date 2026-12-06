<?php

declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart\Service;

use AfterSaleSW6Plugin\Core\Checkout\Cart\Extension\AfterSaleCartExtension;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;
use Shopware\Core\Framework\Context;
use Shopware\Core\Checkout\Cart\Cart;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\AndFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use SVG\Shims\Str;

class AfterSaleDiscountService
{
    public function __construct(
        private EntityRepository $afterSaleDiscountRepository,
    ) {}

    public function isDiscountValid(?AfterSaleDiscountEntity $discount): bool
    {
        if (!$discount) {
            return false;
        }

        $now = new \DateTimeImmutable();
        $createdAt = $discount->getCreatedAt();
        $expirationMinutes = $discount->getDiscountExpiration();

        $expiryDate = \DateTimeImmutable::createFromInterface($createdAt)
            ->modify(sprintf('+%d minutes', $expirationMinutes));

        if ($now > $expiryDate) {
            return false;
        }

        return true;
    }

    public function getDiscountByCode(string $discountCode, SalesChannelContext $context): ?AfterSaleDiscountEntity
    {
        if (!$context->getCustomerId()) {
            return null;
        }

        $criteria = new Criteria();
        $criteria->addAssociation('afterSaleProduct');
        $criteria->addFilter(new AndFilter([
            new EqualsFilter('customerId', $context->getCustomerId()),
            new EqualsFilter('active', true),
            new EqualsFilter('discountCode', $discountCode),
            new EqualsFilter('afterSaleProduct.active', true)
        ]));

        /** @var ?AfterSaleDiscountEntity $discount */
        $discount = $this->afterSaleDiscountRepository->search($criteria, $context->getContext())->first();

        return $discount;
    }
}
