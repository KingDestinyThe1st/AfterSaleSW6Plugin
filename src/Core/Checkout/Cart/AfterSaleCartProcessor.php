<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart;

use Psr\Log\LoggerInterface;
use Shopware\Core\Checkout\Cart\Cart;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\Checkout\Cart\CartBehavior;
use Shopware\Core\Checkout\Cart\LineItem\LineItem;
use Shopware\Core\Checkout\Cart\CartProcessorInterface;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Core\Checkout\Cart\LineItem\CartDataCollection;
use Shopware\Core\Checkout\Cart\Price\QuantityPriceCalculator;
use Shopware\Core\Checkout\Promotion\Cart\PromotionItemBuilder;
use Shopware\Core\Checkout\Cart\Price\Struct\QuantityPriceDefinition;
use Shopware\Core\Checkout\Promotion\Cart\PromotionCartInformationTrait;
use AfterSaleSW6Plugin\Core\Checkout\Cart\Extension\AfterSaleCartExtension;
use AfterSaleSW6Plugin\Core\Checkout\Cart\Struct\AfterSaleDiscountActivity;
use Shopware\Core\Framework\DataAbstractionLayer\Cache\EntityCacheKeyGenerator;
use AfterSaleSW6Plugin\Core\Checkout\Cart\Extension\DoNotAutoAddCartExtension;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductCollection;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;
use Shopware\Core\System\Locale\LanguageLocaleCodeProvider;
use Symfony\Contracts\Translation\TranslatorInterface;

class AfterSaleCartProcessor implements CartProcessorInterface
{
    use PromotionCartInformationTrait;

    const AFTER_SALE_LINE_ITEM = "after-sale-discount";

    const LINE_ITEM_PREFIX = "after-sale-";

    private bool $processDoNotAutoAddDiscounts = false;

    public function __construct(
        private readonly QuantityPriceCalculator $calculator,
        private readonly LoggerInterface $logger,
        private readonly EntityCacheKeyGenerator $generator,
        private readonly TranslatorInterface $translator,
        private readonly LanguageLocaleCodeProvider $localeCodeProvider
    ){
    }

    public function process(CartDataCollection $data, Cart $original, Cart $toCalculate, SalesChannelContext $context, CartBehavior $behavior): void
    {
        /** @var ?AfterSaleDiscountCollection $discount */
        $discounts = $data->get(AfterSaleCartCollector::AFTER_SALE_DISCOUNTS);
        $promotedProductIds =  $data->get(AfterSaleCartCollector::AFTER_SALE_DISCOUNT_PROMOTED_PRODUCT_IDS) ?? [];

        if(!$discounts?->getElements() || !$promotedProductIds){
            return;
        }

        $hash = $this->generator->getSalesChannelContextHash($context);
        $lineItems = $toCalculate->getLineItems()->filterType(LineItem::PRODUCT_LINE_ITEM_TYPE);
        $organizedDiscounts = $this->organizeAfterSaleDiscounts($discounts, $original, $toCalculate);
        $organizedProductLineItems = [];
        $extension = $this->getExtension($original);
        $languageId = $context->getContext()->getLanguageId();
        $localeCode = $this->localeCodeProvider->getLocaleForLanguageId($languageId);
        
        foreach ($lineItems as $lineItem) {
            $isValidForDiscount = $this->isValidForDiscount(
                $lineItem, 
                $data->get(AfterSaleCartCollector::AFTER_SALE_DISCOUNT_PROMOTED_PRODUCT_IDS)
            );

            if(!$isValidForDiscount){
                continue;
            }

            /**
             * @var ?AfterSaleDiscountEntity $discount
             */
            $discount = $organizedDiscounts[$lineItem->getReferencedId()] ?? null; 
            if(!$discount){
                continue;
            }

            $organizedProductLineItems[$lineItem->getReferencedId()] = $lineItem;
            $autoAddDiscount = $discount->getAfterSaleProduct()?->getAutoAddDiscountToCart();
            if(!$autoAddDiscount){
                $this->processDoNotAutoAddDiscounts = true;
                continue;
            }

            $discountId = $discount->getId();
            $activity = $extension->getActivity($discountId);
            $isRemoved = $activity?->getIsRemovedFromCart();
            if($isRemoved){
                continue;   
            }

            $percentage = (float) $discount->getPercentageDiscount();
            $unitPrice = $lineItem->getPrice()?->getUnitPrice();
            $label = $this->translator->trans('afterSale.discountLineItemLabel', [
                        '%code%' => $discount->getDiscountCode()
                    ], null, $localeCode);       

            $id = self::LINE_ITEM_PREFIX . $discount->getDiscountCode();
            $discountItem = new LineItem($id, self::AFTER_SALE_LINE_ITEM);
            $discountItem
                ->setGood(false)
                ->setStackable(true)
                ->setRemovable(true)
                ->setQuantity($lineItem->getQuantity())
                ->setReferencedId($lineItem->getReferencedId())
                ->setRequirement(null)
                ->setDeliveryInformation(null)
                ->setLabel($label)
                ->setPayloadValue('discountId', $discountId);


            $discountPerUnit = ($unitPrice * ($percentage / 100)) * -1;
            $definition = new QuantityPriceDefinition(
                            $discountPerUnit,
                            $lineItem->getPrice()?->getTaxRules(),
                            $lineItem->getQuantity()
                        );

            $discountItem->setPriceDefinition($definition);

            try {
                $calculatedPrice = $this->calculator->calculate($definition, $context);
                $discountItem->setPrice($calculatedPrice);
                $discountItem->setDataContextHash($hash);
                $toCalculate->add($discountItem);
            } catch (\Exception $e) {
                $this->logger->debug('ProcessAutoAddDiscounts-'.$e->getMessage(), [$e]);
                continue; 
            }
        }

        $this->processDoNotAutoAddDiscounts(
            $data,
            $original,
            $toCalculate,
            $hash,
            $organizedDiscounts,
            $organizedProductLineItems,
            $context,
            $behavior
        );

        $toCalculate->addExtension(AfterSaleCartExtension::KEY, $extension);
    }

    private function processDoNotAutoAddDiscounts(
        CartDataCollection $data, 
        Cart $original, 
        Cart $toCalculate,
        string $hash,
        array $organizedDiscounts, 
        array $organizedProductLineItems, 
        SalesChannelContext $context, 
        CartBehavior $behavior
    ): void
    {
        if(!$this->processDoNotAutoAddDiscounts){
            return;
        }

        $lineItems = $original->getLineItems()->filterType(self::AFTER_SALE_LINE_ITEM);

        foreach ($lineItems as $lineItem) {
            /**
             * @var ?AfterSaleDiscountEntity $discount
             */
            $discount = $organizedDiscounts[$lineItem->getReferencedId()] ?? null;
            if(!$discount){
                continue;
            }

            $autoAddDiscount = $discount->getAfterSaleProduct()?->getAutoAddDiscountToCart();
            if($autoAddDiscount){
                continue;
            }

            /** @var ?LineItem $productLineItem */
            $productLineItem = $organizedProductLineItems[$lineItem->getReferencedId()] ?? null;
            if(!$productLineItem){
                continue;
            }

            $percentage = (float) $discount->getPercentageDiscount();
            $unitPrice = $productLineItem->getPrice()?->getUnitPrice();
            $lineItem
                ->setGood(false)
                ->setStackable(true)
                ->setRemovable(true)
                ->setQuantity($productLineItem->getQuantity())
                ->setReferencedId($productLineItem->getReferencedId())
                ->setRequirement(null)
                ->setDeliveryInformation(null)
                ->setPayloadValue('discountId', $discount->getId());
            
            $discountPerUnit = ($unitPrice * ($percentage / 100)) * -1;
            $definition = new QuantityPriceDefinition(
                            $discountPerUnit,
                            $productLineItem->getPrice()?->getTaxRules(),
                            $productLineItem->getQuantity()
                        );

            $lineItem->setPriceDefinition($definition);

            try {
                $calculatedPrice = $this->calculator->calculate($definition, $context);
                $lineItem->setPrice($calculatedPrice);
                $lineItem->setDataContextHash($hash);
                $toCalculate->add($lineItem);
            } catch (\Exception $e) {
                $this->logger->debug('ProcessAutoAddDiscounts-'.$e->getMessage(), [$e]);
                continue; 
            }            
        }
    }

    /**
     * This method reorganizes the discount entity in an easily accessible array like
     * [promotedProductId[discountEntity], promotedProductId[discountEntity] ]
     * And also cleans the 
     *
     * @param AfterSaleDiscountCollection $afterSaleDiscounts
     * @param array $promotedProductIds
     * @return array
     */
    private function organizeAfterSaleDiscounts(AfterSaleDiscountCollection $afterSaleDiscounts, Cart $original): array
    {
        $now = new \DateTimeImmutable();
        $organizedDiscounts = [];       
        $extension = $this->getExtension($original);

        /** @var AfterSaleDiscountEntity $discount */
        foreach ($afterSaleDiscounts as $discount) {
            $createdAt = $discount->getCreatedAt();
            $expirationMinutes = $discount->getDiscountExpiration();
            $discountId = $discount->getId();

            $expiryDate = \DateTimeImmutable::createFromInterface($createdAt)
                ->modify(sprintf('+%d minutes', $expirationMinutes));

            if ($now > $expiryDate) {
                $discount->setActive(false);
                $afterSaleDiscounts->remove($discountId);
                continue;
            }

            $organizedDiscounts[$discount->getPromotedProductId()] = $discount;
            if(!$extension->hasActivity($discountId)){
                $extension->addActivity(new AfterSaleDiscountActivity($discountId, false), $discountId);
                continue;
            }
        }

        return $organizedDiscounts;
    }

    private function isValidForDiscount(LineItem $lineItem, ?array $promotedProductIds): bool
    {
        $bool = in_array($lineItem->getReferencedId(), $promotedProductIds ?? [], true);
        return $bool;
    }

    private function getExtension(Cart $cart): AfterSaleCartExtension
    {
        if (!$cart->hasExtension(AfterSaleCartExtension::KEY)) {
            $cart->addExtension(AfterSaleCartExtension::KEY, new AfterSaleCartExtension());
        }

        return $cart->getExtension(AfterSaleCartExtension::KEY);
    }
}