<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Content\AfterSaleProduct;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;
use AfterSaleSW6Plugin\Core\Content\AfterSaleProduct\AfterSaleProductEntity;

/**
 * @method void               add(AfterSaleProductEntity $entity)
 * @method void               set(string $key, AfterSaleProductEntity $entity)
 * @method AfterSaleProductEntity[]    getIterator()
 * @method AfterSaleProductEntity[]    getElements()
 * @method AfterSaleProductEntity|null get(string $key)
 * @method AfterSaleProductEntity|null first()
 * @method AfterSaleProductEntity|null last()
 */
class AfterSaleProductCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return AfterSaleProductEntity::class;
    }
}