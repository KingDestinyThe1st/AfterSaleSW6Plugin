<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Subscriber;

use Psr\Log\LoggerInterface;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\Framework\Util\Random;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use AfterSaleSW6Plugin\Core\Checkout\Cart\AfterSaleCartProcessor;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductEntity;
use Shopware\Core\Checkout\Cart\Event\CheckoutOrderPlacedCriteriaEvent;
use Shopware\Core\Checkout\Cart\Event\CheckoutOrderPlacedEvent;
use Shopware\Core\Checkout\Order\Aggregate\OrderLineItem\OrderLineItemCollection;

class CheckoutOrderSubscriber implements EventSubscriberInterface
{
    const INSERT = "insert";
    
    public function __construct(
        private EntityRepository $afterSaleDiscountRepository,
        private readonly LoggerInterface $logger,
    ){
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CheckoutOrderPlacedEvent::class => 'onOrderPlaced',
            CheckoutOrderPlacedCriteriaEvent::class => 'updateCriteria'
        ];
    }

    public function onOrderPlaced(CheckoutOrderPlacedEvent $event): void
    {
        $lineItems = $event->getOrder()->getLineItems();
        $orderCustomer = $event->getOrder()->getOrderCustomer();
        $context = $event->getContext();

        if (!$lineItems || !$orderCustomer) {
            return;
        }

        foreach ($lineItems as $lineItem) {
            if($lineItem->getType() === AfterSaleCartProcessor::AFTER_SALE_LINE_ITEM){
                continue;
            }

            $product = $lineItem->getProduct();
            /** @var AfterSaleProductEntity $afterSaleProduct */
            $afterSaleProduct = $product->getExtension('afterSaleProduct');
            $isValid = $this->isAfterSaleProductValid($afterSaleProduct);
            if(!$isValid){
                continue;
            }

            try {
                $code = mb_strtoupper(Random::getAlphanumericString(6));
                $orderId = $lineItem->getOrderId();
                $this->afterSaleDiscountRepository->create([
                    [
                        'id' => Uuid::randomHex(),
                        'afterSaleProductId' => $afterSaleProduct->getId(),
                        'orderId' => $orderId,
                        'customerId' => $orderCustomer->getCustomerId(),
                        'productId' => $product->getId(),
                        'promotedProductId' => $afterSaleProduct->getPromotedProductId(),
                        'discountCode' => $code,
                        'discountType' => $afterSaleProduct->getDiscountType(),
                        'discountExpiration' => $afterSaleProduct->getDiscountExpiration(),
                        'discountedOrderId' => null,
                        'percentageDiscount' => $afterSaleProduct->getPercentageDiscount(),
                        'active' => true,
                    ]
                ], $context);

            } catch (\Throwable $th) {
                $this->logger->debug('AfterSaleSW6Plugin-onOrderPlaced-' . $th->getMessage(), [$th]);   
            } 
        }

        $this->updateAfterSaleDiscounts($lineItems, $context);
    }

    public function updateCriteria(CheckoutOrderPlacedCriteriaEvent $event): void
    {
        $criteria = $event->getCriteria();
        $criteria->addAssociation('lineItems.product');
    }

    /**
     * isAfterSaleProductValid
     *
     * @param AfterSaleProductEntity|null $afterSaleProduct
     * @return boolean
     */
    private function isAfterSaleProductValid(?AfterSaleProductEntity $afterSaleProduct): bool
    {
        if (!$afterSaleProduct || !$afterSaleProduct->isActive()) {
            return false;
        }

        if (!$afterSaleProduct->getProductId() || 
            !$afterSaleProduct->getPromotedProductId()) {
            return false;
        }

        if (!$afterSaleProduct->getPercentageDiscount() || 
            !$afterSaleProduct->getDiscountExpiration() || 
            !$afterSaleProduct->getDiscountType()) {
            return false;
        }

        return true;
    }

    private function updateAfterSaleDiscounts(
        OrderLineItemCollection $orderLineItemCollection,
        Context $context
    ): void
    {
        $orderLineItems = $orderLineItemCollection->filterByType(AfterSaleCartProcessor::AFTER_SALE_LINE_ITEM)->getElements();
        
        foreach($orderLineItems as $orderLineItem){
            $discountId = $orderLineItem->getPayload()['discountId'] ?? null;
            if(!$discountId){
                continue;
            }

            $data = [
                'id' => $discountId,
                'active' => false,
                "discountedOrderId" => $orderLineItem->getOrderId()
            ];

            $this->afterSaleDiscountRepository->update([$data], $context);
        }
    }
}