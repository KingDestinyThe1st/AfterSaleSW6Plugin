<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Subscriber;

use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;
use Shopware\Core\Checkout\Cart\LineItem\LineItem;
use Shopware\Core\Checkout\Cart\SalesChannel\CartService;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Shopware\Storefront\Page\Checkout\Finish\CheckoutFinishPageLoadedEvent;
use Shopware\Core\Checkout\Cart\LineItemFactoryHandler\ProductLineItemFactory;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Page\Checkout\Finish\CheckoutFinishPageOrderCriteriaEvent;

class CheckoutPageSubscriber implements EventSubscriberInterface
{
    const AFTER_SALE_PAYLOAD = 'after-sale';

    private bool $hasManualActions = false;

    private array $timers = [];

    private array $createdDates = [];


    public function __construct(
        private readonly CartService $cartService,
        private readonly ProductLineItemFactory $productLineItemFactory,
    ){
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CheckoutFinishPageLoadedEvent::class => 'onFinishPageLoaded',
            CheckoutFinishPageOrderCriteriaEvent::class => 'onOrderCriteria'
        ];
    }

    /**
     * After checkout, this method tries to add the product(s) to the cart automatically if
     * permitted in the initiator product settings 
     */
    public function onFinishPageLoaded(CheckoutFinishPageLoadedEvent $event): void
    {
        $order = $event->getPage()->getOrder();

        /** @var ?AfterSaleDiscountCollection $afterSaleDiscountCollection */
        $afterSaleDiscountCollection = $order->getExtension('afterSaleDiscounts');
        $discounts = $afterSaleDiscountCollection?->getElements();
        if(!$discounts){
            return;
        }
        
        /** @var AfterSaleDiscountEntity $discount */
        foreach ($discounts as $discount) {
            if(!$this->isAfterSaleDiscountValid($discount)){
                continue;
            }

            $afterSaleProduct = $discount->getAfterSaleProduct();
            if(!$afterSaleProduct){
                continue;
            }

            /**
             * Create data for the custom fields
             */
            $this->timers[$discount->getId()] = $discount->getDiscountExpiration() ?? 0;
            $this->createdDates[$discount->getId()] = $discount->getCreatedAt();

            $autoAddProductToCart = $afterSaleProduct->getAutoAddProductToCart();
            if(!$autoAddProductToCart){
                $this->hasManualActions = true;
                continue;
            }

            $payload = [
                'afterSaleProductId' => $discount->getAfterSaleProductId(),
                'afterSaleDiscountId' => $discount->getId()
            ];

            $this->addProductToCart(
                $discount->getPromotedProductId(),
                1,
                $payload,
                $event->getSalesChannelContext()
            );
            
            $autoAddDiscountToCart = $afterSaleProduct->getAutoAddDiscountToCart();
            if(!$autoAddDiscountToCart){
                $this->hasManualActions = true;
                continue;
            }
        }

        /**
         * Save these valuable data in custom field
         */
        $order->setCustomFields([
            'AfterSaleSW6PluginTimers' => $this->timers,
            'AfterSaleSW6PluginCreatedDates' => $this->createdDates,
            'AfterSaleSW6PluginHasManualActions' => $this->hasManualActions
        ]);
    }

    public function onOrderCriteria(CheckoutFinishPageOrderCriteriaEvent $event): void
    {
        $event->getCriteria()->addAssociation('afterSaleDiscounts');
        $event->getCriteria()->addAssociation('afterSaleDiscounts.afterSaleProduct');
        $event->getCriteria()->addAssociation('afterSaleDiscounts.promotedProduct.cover.media');
    }
    
    private function isAfterSaleDiscountValid(?AfterSaleDiscountEntity $afterSaleDiscount): bool
    {
        if (!$afterSaleDiscount || !$afterSaleDiscount->isActive() || !$afterSaleDiscount->getDiscountExpiration()) {
            return false;
        }

        if ($afterSaleDiscount->getUpdatedAt() || $afterSaleDiscount->getDiscountedOrderId()) {
            return false;
        }

        if($this->hasDiscountExpired($afterSaleDiscount)){
            return false;
        }

        return true;
    }

    private function hasDiscountExpired(AfterSaleDiscountEntity $afterSaleDiscount): bool
    {
        $createdAt = $afterSaleDiscount->getCreatedAt();
        $expirationMinutes = $afterSaleDiscount->getDiscountExpiration();
        $expiryDate = \DateTimeImmutable::createFromInterface($createdAt)->modify(sprintf('+%d minutes', $expirationMinutes));
        $now = new \DateTimeImmutable();
        if ($now > $expiryDate) {
            return true;
        }

        return false;                
    }

    private function addProductToCart(string $productId, int $quantity, array $payload, SalesChannelContext $context): void
    {
        $cart = $this->cartService->getCart($context->getToken(), $context);
        if($cart->has($productId)){
            return;
        }

        $lineItem = $this->productLineItemFactory->create([
            'id' => $productId,
            'referencedId' => $productId,
            'type' => LineItem::PRODUCT_LINE_ITEM_TYPE,
            'quantity' => $quantity,
        ], $context);
        $lineItem = $lineItem->setPayloadValue(self::AFTER_SALE_PAYLOAD, $payload);

        $this->cartService->add($cart, $lineItem, $context);
    }
}