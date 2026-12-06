<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount;

use Shopware\Core\Checkout\Order\OrderDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountDefinition;

class AfterSaleDiscountExtension extends EntityExtension
{
    public function extendFields(FieldCollection $collection): void
    {
        $collection->add(
            new OneToManyAssociationField(
                'afterSaleDiscounts',
                AfterSaleDiscountDefinition::class, 
                'order_id',
                'id'      
            )
        );
    }

    public function getEntityName(): string
    {
        return OrderDefinition::ENTITY_NAME; 
    }
}