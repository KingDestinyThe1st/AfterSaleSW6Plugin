<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleProduct;

use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\BoolField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\ApiAware;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToOneAssociationField;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductCollection;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IntField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;

class AfterSaleProductDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'alpha_ceema_after_sale_product';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return AfterSaleProductEntity::class;
    }

    public function getCollectionClass(): string
    {
        return AfterSaleProductCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
         return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new ApiAware(), new Required(), new PrimaryKey()),
            (new FkField('product_id', 'productId', ProductDefinition::class))->addFlags(new ApiAware(), new Required()),
            (new FkField('promoted_product_id', 'promotedProductId', ProductDefinition::class))->addFlags(new ApiAware()),
            (new BoolField('active', 'active'))->addFlags(new ApiAware()),
            (new BoolField('auto_add_product_to_cart', 'autoAddProductToCart'))->addFlags(new ApiAware()),
            (new BoolField('auto_add_discount_to_cart', 'autoAddDiscountToCart'))->addFlags(new ApiAware()),
            (new IntField('percentage_discount', 'percentageDiscount'))->addFlags(new ApiAware()),
            (new IntField('discount_expiration', 'discountExpiration'))->addFlags(new ApiAware()),
            (new StringField('discount_type', 'discountType'))->addFlags(new ApiAware()),
            (new OneToOneAssociationField('product', 'product_id', 'id', ProductDefinition::class, false))->addFlags(new ApiAware()),
            (new ManyToOneAssociationField('promotedProduct', 'promoted_product_id', ProductDefinition::class, 'id', false))->addFlags(new ApiAware())
        ]);
    }
}