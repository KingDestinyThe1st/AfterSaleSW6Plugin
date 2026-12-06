<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;

/**
 * @method void               add(AfterSaleDiscountEntity $entity)
 * @method void               set(string $key, AfterSaleDiscountEntity $entity)
 * @method AfterSaleDiscountEntity[]    getIterator()
 * @method AfterSaleDiscountEntity[]    getElements()
 * @method AfterSaleDiscountEntity|null get(string $key)
 * @method AfterSaleDiscountEntity|null first()
 * @method AfterSaleDiscountEntity|null last()
 */
class AfterSaleDiscountCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return AfterSaleDiscountEntity::class;
    }
}