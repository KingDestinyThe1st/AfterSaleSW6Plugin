<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Storefront\Page\Account\AfterSaleDiscount;

use Shopware\Core\Framework\DataAbstractionLayer\Search\EntitySearchResult;
use Shopware\Storefront\Page\Page;

class AfterSaleDiscountPage extends Page
{
    protected ?EntitySearchResult $discounts = null;

    public function getDiscounts(): ?EntitySearchResult
    {
        return $this->discounts;
    }

    public function setDiscounts(EntitySearchResult $discounts): void
    {
        $this->discounts = $discounts;
    }
}