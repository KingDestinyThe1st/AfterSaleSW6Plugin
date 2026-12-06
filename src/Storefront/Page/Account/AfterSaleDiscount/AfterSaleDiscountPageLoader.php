<?php declare(strict_types=1);

namespace AfterSaleSW6Plugin\Storefront\Page\Account\AfterSaleDiscount;

use AfterSaleSW6Plugin\Storefront\Page\Account\AfterSaleDiscount\AfterSaleDiscountPage;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Sorting\FieldSorting;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Page\GenericPageLoaderInterface;
use Symfony\Component\HttpFoundation\Request;

class AfterSaleDiscountPageLoader
{
    public function __construct(
        private readonly GenericPageLoaderInterface $genericPageLoader,
        private readonly EntityRepository $afterSaleDiscountRepository
    ) {}

    public function load(Request $request, SalesChannelContext $context): AfterSaleDiscountPage
    {
        $page = $this->genericPageLoader->load($request, $context);
        $page = AfterSaleDiscountPage::createFrom($page);

        $customer = $context->getCustomer();
        if (!$customer) {
            return $page;
        }

        $limit = 10;
        $p = $request->query->getInt('p', 1);

        $criteria = new Criteria();
        $criteria->addAssociation('promotedProduct.cover.media');
        $criteria->addFilter(new EqualsFilter('customerId', $customer->getId()));
        $criteria->addSorting(new FieldSorting('createdAt', FieldSorting::DESCENDING));
        
        $criteria->setLimit($limit);
        $criteria->setOffset(($p - 1) * $limit);
        $criteria->setTotalCountMode(Criteria::TOTAL_COUNT_MODE_EXACT);

        $result = $this->afterSaleDiscountRepository->search($criteria, $context->getContext());
        
        $page->setDiscounts($result);

        return $page;
    }
}