<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount;

use Shopware\Core\Checkout\Order\OrderDefinition;
use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Checkout\Customer\CustomerDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IntField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\BoolField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\ApiAware;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductDefinition;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;

class AfterSaleDiscountDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'alpha_ceema_after_sale_discount';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return AfterSaleDiscountEntity::class;
    }

    public function getCollectionClass(): string
    {
        return AfterSaleDiscountCollection::class;
    }

    protected function defineFields(): FieldCollection
    {

         return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new ApiAware(), new Required(), new PrimaryKey()),
            
            (new FkField('after_sale_product_id', 'afterSaleProductId', AfterSaleProductDefinition::class))->addFlags(new ApiAware(), new Required()),
            (new FkField('order_id', 'orderId', OrderDefinition::class))->addFlags(new ApiAware(), new Required()),
            (new FkField('customer_id', 'customerId', CustomerDefinition::class))->addFlags(new ApiAware(), new Required()),
            (new FkField('discounted_order_id', 'discountedOrderId', OrderDefinition::class))->addFlags(new ApiAware()),
            (new FkField('product_id', 'productId', ProductDefinition::class))->addFlags(new ApiAware(), new Required()),
            (new FkField('promoted_product_id', 'promotedProductId', ProductDefinition::class))->addFlags(new ApiAware(), new Required()),
            
            (new StringField('discount_code', 'discountCode'))->addFlags(new ApiAware()),
            (new IntField('discount_expiration', 'discountExpiration'))->addFlags(new ApiAware()),
            (new StringField('discount_type', 'discountType'))->addFlags(new ApiAware()),
            (new IntField('percentage_discount', 'percentageDiscount'))->addFlags(new ApiAware()),
            (new BoolField('active', 'active'))->addFlags(new ApiAware()),

            (new ManyToOneAssociationField('promotedProduct', 'promoted_product_id', ProductDefinition::class, 'id', false))->addFlags(new ApiAware()),

            (new ManyToOneAssociationField('order', 'order_id', OrderDefinition::class, 'id', false))->addFlags(new ApiAware()),
            (new ManyToOneAssociationField('discountedOrder', 'discounted_order_id', OrderDefinition::class, 'id', false))->addFlags(new ApiAware()),
            (new ManyToOneAssociationField('afterSaleProduct', 'after_sale_product_id', AfterSaleProductDefinition::class, 'id', false))->addFlags(new ApiAware()),
        ]);
    }
}