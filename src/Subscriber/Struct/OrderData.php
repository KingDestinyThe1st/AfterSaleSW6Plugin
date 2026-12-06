<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Subscriber\Struct;

use Shopware\Core\Checkout\Order\Aggregate\OrderLineItem\OrderLineItemCollection;
use Shopware\Core\Framework\Struct\Struct;

class OrderData extends Struct
{
    public function __construct(
        private string $orderId,
        private string $customerId,
        private ?OrderLineItemCollection $orderLineItemCollection
    ){
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function setOrderId(string $id): void
    {
        $this->orderId = $id;
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function setCustomerId(string $id): void
    {
        $this->customerId = $id;
    }

    public function getOrderLineItemCollection(): ?OrderLineItemCollection
    {
        return $this->orderLineItemCollection;
    }

    public function setOrderLineItemCollection(?OrderLineItemCollection $orderLineItemCollection): void
    {
        $this->orderLineItemCollection = $orderLineItemCollection;
    }   
}