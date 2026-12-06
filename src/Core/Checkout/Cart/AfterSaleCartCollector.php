<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart;

use AfterSaleSW6Plugin\Core\Checkout\Cart\Extension\AfterSaleCartExtension;
use Shopware\Core\Framework\Context;
use Shopware\Core\Checkout\Cart\Cart;
use Shopware\Core\Profiling\Profiler;
use Shopware\Core\Checkout\Cart\CartBehavior;
use Shopware\Core\Checkout\Cart\LineItem\LineItem;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\Checkout\Cart\CartDataCollectorInterface;
use Shopware\Core\Checkout\Cart\LineItem\CartDataCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\AndFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;

class AfterSaleCartCollector implements CartDataCollectorInterface
{
    const AFTER_SALE_DISCOUNTS = 'after-sale-discounts';
    const AUTO_ADD_DISCOUNTS = 'after-sale-auto-add-discounts';
    const DO_NOT_AUTO_ADD_DISCOUNTS = 'after-sale-do-not-auto-add-discounts';
    const AFTER_SALE_DISCOUNT_PROMOTED_PRODUCT_IDS = 'after-sale-discount-promoted-product-ids';

    public function __construct(
       private readonly EntityRepository $afterSaleDiscountRepository
    ){
    }

    public function collect(CartDataCollection $data, Cart $original, SalesChannelContext $context, CartBehavior $behavior): void
    {
        Profiler::trace('afterSale::discount::collect', function () use ($data, $original, $context, $behavior): void {
            $customerId = $context->getCustomerId();
            if(!$customerId){
                return;
            }
            
            $lineItems = $original->getLineItems()->filterFlatByType(LineItem::PRODUCT_LINE_ITEM_TYPE);
            if(empty($lineItems)){
                return;
            }

            $discounts = $this->getActiveDiscounts($customerId, $context->getContext());
            if(!$discounts?->getElements()){
                return;
            }

            $promotedProductIds = array_values(
                $discounts->fmap(fn(AfterSaleDiscountEntity $discount) => $discount->getPromotedProductId())
            );

            $data->set(self::AFTER_SALE_DISCOUNTS, $discounts);
            $data->set(self::AFTER_SALE_DISCOUNT_PROMOTED_PRODUCT_IDS, $promotedProductIds);
        });
    }

    private function getActiveDiscounts(string $customerId, Context $context): ?AfterSaleDiscountCollection
    {
        $criteria = new Criteria();
        $criteria->addAssociation('afterSaleProduct');
        $criteria->addFilter(new AndFilter([
            new EqualsFilter('customerId', $customerId),
            new EqualsFilter('active', true),
            new EqualsFilter('afterSaleProduct.active', true)
        ]));
        $afterSaleDiscounts = $this->afterSaleDiscountRepository->search($criteria, $context)->getEntities();
        return $afterSaleDiscounts;
    }
}