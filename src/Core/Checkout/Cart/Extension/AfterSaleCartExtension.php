<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Core\Checkout\Cart\Extension;

use AfterSaleSW6Plugin\Core\Checkout\Cart\Struct\AfterSaleDiscountActivity;
use Shopware\Core\Framework\Log\Package;
use Shopware\Core\Framework\Struct\Struct;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountCollection;
use AfterSaleSW6Plugin\Core\Content\AfterSaleDiscount\AfterSaleDiscountEntity;

#[Package('checkout')]
class AfterSaleCartExtension extends Struct
{
    /**
     * this is the key that should be
     * used for the cart extension
     */
    final public const KEY = 'after-sale-cart';

    protected $activity = [];

    /** @var string[] $discountCodes */
    protected $discountCodes = [];

    public function __construct(
        private ?AfterSaleDiscountCollection $discounts = null,
    ){
        $this->discounts = $discounts;
    }

    public function addDiscount(AfterSaleDiscountEntity $discount): void
    {
       $this->discounts->add($discount);
    }

    public function setDiscounts(AfterSaleDiscountCollection $discounts): void 
    {
       $this->discounts = $discounts;
    }

    public function getDiscounts(): AfterSaleDiscountCollection
    {
       return $this->discounts;
    }

    public function addDiscountCode(string $code): void
    {
        if ($this->hasdiscountCode($code)) {
            return;
        }

        $this->discountCodes[] = $code;
    }

    public function removeDiscountCode(string $code): void
    {
        $key = array_search($code, $this->discountCodes, true);

        if ($key !== false) {
            unset($this->discountCodes[$key]);
            $this->discountCodes = array_values($this->discountCodes);
        }
    }

    public function hasDiscountCode(string $code): bool
    {
        return in_array($code, $this->discountCodes, true);
    }

    public function getDiscountCodes(): array
    {
        return $this->discountCodes;
    }

    public function addActivity(AfterSaleDiscountActivity $activity, string $id): void
    {
        if($this->hasActivity($id)){
            return;
        }

        $this->activity[$id] = $activity; 
    }

    public function getAllActivities(): array
    {
        return $this->activity;
    }

    public function getActivity(string $id): ?AfterSaleDiscountActivity
    {
        return $this->activity[$id] ?? null;
    }

    public function hasActivity(string $id): bool
    {
        try {
            if($this->activity[$id] === 'undefined' || !$this->activity[$id]  ){
                return false;
            }
        } catch (\Throwable $th) {
            return false;
        }
        
        return true;
    }

    public function removeActivity(string $id): void
    {
        if(!$this->hasActivity($id)){
            return;
        }

        unset($this->discountCodes[$id]);
    }

    public function removeAllActivities(): void
    {
        $this->activity = [];
    }

    

}