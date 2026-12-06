<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Subscriber;

use AfterSaleSW6Plugin\Core\Checkout\Cart\AfterSaleCartProcessor;
use AfterSaleSW6Plugin\Core\Checkout\Cart\Extension\AfterSaleCartExtension;
use AfterSaleSW6Plugin\Core\Checkout\Cart\service\AfterSaleDiscountService;
use Psr\Log\LoggerInterface;
use Shopware\Core\Checkout\Cart\AbstractCartPersister;
use Shopware\Core\Checkout\Cart\Cart;
use Shopware\Core\Checkout\Cart\Event\BeforeLineItemAddedEvent;
use Shopware\Core\Checkout\Cart\Event\BeforeLineItemRemovedEvent;
use Shopware\Core\Checkout\Cart\LineItem\LineItem;
use Shopware\Core\Checkout\Cart\Price\Struct\PercentagePriceDefinition;
use Shopware\Core\Checkout\Promotion\Cart\Extension\CartExtension;
use Shopware\Core\Checkout\Promotion\Cart\PromotionCartAddedInformationError;
use Shopware\Core\Checkout\Promotion\Cart\PromotionCartDeletedInformationError;
use Shopware\Core\Checkout\Promotion\Cart\PromotionProcessor;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\Locale\LanguageLocaleCodeProvider;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class PromotionSubscriber implements EventSubscriberInterface
{
    const KEY = "after-sale-discount";
    
    public function __construct(
        private readonly AfterSaleDiscountService $discountService,
        private readonly LoggerInterface $logger,
        private readonly AbstractCartPersister $cartPersister,
        private readonly TranslatorInterface $translator,
        private readonly LanguageLocaleCodeProvider $localeCodeProvider
    ){
    }

    public static function getSubscribedEvents(): array
    {
        return [
            BeforeLineItemAddedEvent::class => 'onBeforeLineItemAdded',
            BeforeLineItemRemovedEvent::class => 'onLineItemRemoved',
        ];
    }

    public function onBeforeLineItemAdded(BeforeLineItemAddedEvent $event)
    {   
        $lineItem = $event->getLineItem();
        if ($lineItem->getType() !== PromotionProcessor::LINE_ITEM_TYPE) {
          return;  
        }

        $code = $lineItem->getReferencedId();
        if ($code === null || $code === '') {
            return;
        }

        $cart = $event->getCart();
        $salesChannelContext = $event->getSalesChannelContext();
        $languageId = $salesChannelContext->getContext()->getLanguageId();
        $localeCode = $this->localeCodeProvider->getLocaleForLanguageId($languageId);
        $discount = $this->discountService->getDiscountByCode($code, $salesChannelContext);
        $isDiscountValid = $this->discountService->isDiscountValid($discount);
        if(!$isDiscountValid){
            return;
        }

        /**
         * Since this is a valid After Sale Discount, we are removing the
         * discount code from SW's own cart extension in this running instance
         * 
         * @var ?CartExtension $cartExtension
         */
        $cartExtension = $cart->getExtension(CartExtension::KEY);
        $cartExtension?->removeCode($code);
        
        /** @var ?AfterSaleCartExtension $extension */
        $extension = $cart->getExtension(AfterSaleCartExtension::KEY);
        $isAutoAdded = $discount->getAfterSaleProduct()?->getAutoAddDiscountToCart();

        try {
            $uniqueKey = AfterSaleCartProcessor::LINE_ITEM_PREFIX . $discount->getDiscountCode();
            $label = $this->translator->trans('alpha-ceema.afterSale.discountLineItemLabel', [
                        '%code%' => $discount->getDiscountCode()
                    ], null, $localeCode);
                     
            $item = new LineItem($uniqueKey, AfterSaleCartProcessor::AFTER_SALE_LINE_ITEM, $lineItem->getReferencedId());
            $item->setLabel($label);
            $item->setReferencedId($discount->getPromotedProductId());
            $item->setGood(false);
            $item->setRemovable(true);
            $item->setPriceDefinition(new PercentagePriceDefinition(0));
            $item->setPayloadValue('discountId', $discount->getId());
                        
            $lineItem->setRemovable(true);
            $cart->remove($lineItem->getId());

            if($isAutoAdded){
                $extension?->getActivity($discount->getId())?->setIsRemovedFromCart(false);   
            }

            $cart->add($item);
            $this->cartPersister->save($cart, $salesChannelContext);
            
            $this->addPromotionAddedNotice($cart, $item);
        } catch (\Throwable $th) {
            $this->logger->debug('AfterSaleSW6Plugin-onBeforeLineItemAdded-' . $th->getMessage(), [$th]);   
        }
    }

    public function onLineItemRemoved(BeforeLineItemRemovedEvent $event): void
    {
        $cart = $event->getCart();
        
        if ($event->getLineItem()->getType() !== AfterSaleCartProcessor::AFTER_SALE_LINE_ITEM) {
            return;
        }

        $lineItem = $event->getLineItem();
        $discountId = $lineItem->getPayloadValue('discountId');
        if(!$discountId){
            return;
        }

        /** @var ?AfterSaleCartExtension $extension */
        $extension = $cart->getExtension(AfterSaleCartExtension::KEY);
        if(!$extension){
            return;
        }

        $extension->getActivity($discountId)?->setIsRemovedFromCart(true);
        $this->addPromotionDeletedNotice($cart, $lineItem);
    }

    private function addPromotionAddedNotice(Cart $cart, LineItem $discountLineItem): void
    {
        $error = new PromotionCartAddedInformationError($discountLineItem);
        $cart->addErrors($error);
    }

    private function addPromotionDeletedNotice(Cart $cart, LineItem $discountLineItem): void
    {
        $error = new PromotionCartDeletedInformationError($discountLineItem);
        $cart->addErrors($error);
    }

}