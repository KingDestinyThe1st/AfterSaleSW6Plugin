<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart\Extension;

use Shopware\Core\Framework\Log\Package;
use Shopware\Core\Framework\Struct\Struct;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;

#[Package('checkout')]
class DoNotAutoAddCartExtension extends Struct
{
    /**
     * this is the key that should be
     * used for the cart extension
     */
    final public const KEY = 'do-not-auto-add-discount';

    /**
     * @var array<string>
     */
    protected $addedCodes = [];

    /**
     * @var AfterSaleDiscountCollection
     */
    protected AfterSaleDiscountCollection $discounts;

    /**
     * @var array<string>
     */
    protected $blockedPromotionIds = [];


    public function addDiscount(AfterSaleDiscountEntity $discount): void
    {
       $this->discounts->add($discount);
    }

    public function setDiscounts(): void 
    {
       $this->discounts = new AfterSaleDiscountCollection();
    }

    public function getDiscounts(): AfterSaleDiscountCollection
    {
       return $this->discounts;
    }

    public function addCode(string $code): void
    {
        if (empty($code)) {
            return;
        }

        if (!\in_array($code, $this->addedCodes, true)) {
            $this->addedCodes[] = $code;
        }
    }

    public function hasCode(string $code): bool
    {
        return \in_array($code, $this->addedCodes, true);
    }

    public function removeCode(string $code): void
    {
        if (empty($code)) {
            return;
        }

        if (\in_array($code, $this->addedCodes, true)) {
            $newList = [];
            foreach ($this->addedCodes as $existingCode) {
                if ($existingCode !== $code) {
                    $newList[] = $existingCode;
                }
            }
            $this->addedCodes = $newList;
        }
    }

    /**
     * @return array<string>
     */
    public function getCodes(): array
    {
        return $this->addedCodes;
    }

    public function blockPromotion(string $id): void
    {
        if (empty($id)) {
            return;
        }

        if (!\in_array($id, $this->blockedPromotionIds, true)) {
            $this->blockedPromotionIds[] = $id;
        }
    }

    public function isPromotionBlocked(string $id): bool
    {
        return \in_array($id, $this->blockedPromotionIds, true);
    }
}
