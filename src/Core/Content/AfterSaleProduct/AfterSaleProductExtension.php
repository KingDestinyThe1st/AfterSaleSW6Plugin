<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleProduct;

use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToOneAssociationField;

class AfterSaleProductExtension extends EntityExtension
{
    public function extendFields(FieldCollection $collection): void
    {
        $collection->add(
            new OneToOneAssociationField(
                'afterSaleProduct', 
                'id', 
                'product_id', 
                AfterSaleProductDefinition::class, 
                true
            )
        );
    }

    public function getEntityName(): string
    {
        return ProductDefinition::ENTITY_NAME; 
    }
}